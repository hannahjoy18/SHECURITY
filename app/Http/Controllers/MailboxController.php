<?php

namespace App\Http\Controllers;

use App\Models\MailMessage;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class MailboxController extends Controller
{
    private const FOLDERS = ['inbox', 'sent', 'drafts', 'spam', 'trash', 'archive'];

    /** All messages that belong to the signed-in user. */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $this->seedIfNeeded($user);

        return response()->json(['messages' => $this->listFor($user)]);
    }

    /** Saves star / read / folder / snooze changes and permanent deletes. */
    public function sync(Request $request): JsonResponse
    {
        $data = $request->validate([
            'changes'                 => ['sometimes', 'array', 'max:500'],
            'changes.*.id'            => ['required', 'integer'],
            'changes.*.folder'        => ['sometimes', Rule::in(self::FOLDERS)],
            'changes.*.prev'          => ['sometimes', 'nullable', Rule::in(self::FOLDERS)],
            'changes.*.starred'       => ['sometimes', 'boolean'],
            'changes.*.read'          => ['sometimes', 'boolean'],
            'changes.*.snoozeUntil'   => ['sometimes', 'nullable', 'integer', 'min:0'],
            'changes.*.date'          => ['sometimes', 'integer', 'min:0'],
            'deletes'                 => ['sometimes', 'array', 'max:500'],
            'deletes.*'               => ['integer'],
        ]);

        $userId = $request->user()->id;

        DB::transaction(function () use ($data, $userId) {
            foreach ($data['changes'] ?? [] as $c) {
                // only ever touch the signed-in user's own copy
                $m = MailMessage::where('user_id', $userId)->find($c['id']);
                if (! $m) {
                    continue;
                }
                if (array_key_exists('folder', $c))      { $m->folder = $c['folder']; }
                if (array_key_exists('prev', $c))        { $m->prev_folder = $c['prev']; }
                if (array_key_exists('starred', $c))     { $m->starred = $c['starred']; }
                if (array_key_exists('read', $c))        { $m->is_read = $c['read']; }
                if (array_key_exists('snoozeUntil', $c)) { $m->snooze_until_ms = $c['snoozeUntil']; }
                if (array_key_exists('date', $c))        { $m->date_ms = $c['date']; }
                $m->save();
            }

            if (! empty($data['deletes'])) {
                MailMessage::where('user_id', $userId)->whereIn('id', $data['deletes'])->delete();
            }
        });

        return response()->json(['ok' => true]);
    }

    /** Sends a message: a copy in the sender's Sent + an Inbox copy for each registered recipient. */
    public function send(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'      => ['nullable', 'integer'],
            'to'      => ['required', 'array', 'min:1', 'max:50'],
            'to.*'    => ['required', 'string', 'email', 'max:255'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body'    => ['nullable', 'string', 'max:50000'],
        ]);

        $user = $request->user();
        $recipients = collect($data['to'])
            ->map(fn ($e) => strtolower(trim($e)))
            ->unique()
            ->values();

        $subject = $data['subject'] ?: '(no subject)';
        $body = str_replace(["\r\n", "\r"], "\n", $data['body'] ?? '');
        $to = $recipients->implode(', ');
        $now = $this->nowMs();
        $undelivered = [];

        DB::transaction(function () use ($data, $user, $recipients, $subject, $body, $to, $now, &$undelivered) {
            // sending a saved draft removes the draft
            if (! empty($data['id'])) {
                MailMessage::where('user_id', $user->id)
                    ->where('folder', 'drafts')
                    ->whereKey($data['id'])
                    ->delete();
            }

            MailMessage::create([
                'user_id'    => $user->id,
                'folder'     => 'sent',
                'from_name'  => 'Me',
                'from_email' => $user->email,
                'to_email'   => $to,
                'subject'    => $subject,
                'body'       => $body,
                'date_ms'    => $now,
                'is_read'    => true,
            ]);

            $accounts = User::whereIn(DB::raw('LOWER(email)'), $recipients->all())
                ->get()
                ->keyBy(fn ($u) => strtolower($u->email));

            foreach ($recipients as $address) {
                $account = $accounts->get($address);

                if (! $account) {
                    $undelivered[] = $address; // no ShecureInbox account with this address
                    continue;
                }

                MailMessage::create([
                    'user_id'    => $account->id,
                    'folder'     => 'inbox',
                    'from_name'  => $user->name,
                    'from_email' => $user->email,
                    'to_email'   => $to,
                    'subject'    => $subject,
                    'body'       => $body,
                    'date_ms'    => $now,
                    'is_read'    => false,
                ]);
            }
        });

        return response()->json([
            'messages'    => $this->listFor($user),
            'undelivered' => $undelivered,
        ]);
    }

    /** Creates or updates a draft. */
    public function draft(Request $request): JsonResponse
    {
        $data = $request->validate([
            'id'      => ['nullable', 'integer'],
            'to'      => ['nullable', 'string', 'max:1000'],
            'subject' => ['nullable', 'string', 'max:255'],
            'body'    => ['nullable', 'string', 'max:50000'],
        ]);

        $user = $request->user();
        $attrs = [
            'to_email' => $data['to'] ?? '',
            'subject'  => $data['subject'] ?? '',
            'body'     => str_replace(["\r\n", "\r"], "\n", $data['body'] ?? ''),
            'date_ms'  => $this->nowMs(),
        ];

        $draft = ! empty($data['id'])
            ? MailMessage::where('user_id', $user->id)->where('folder', 'drafts')->find($data['id'])
            : null;

        if ($draft) {
            $draft->update($attrs);
        } else {
            $draft = MailMessage::create($attrs + [
                'user_id'    => $user->id,
                'folder'     => 'drafts',
                'from_name'  => 'Me',
                'from_email' => $user->email,
                'is_read'    => true,
            ]);
        }

        return response()->json(['message' => $draft->fresh()->toClient()]);
    }

    private function listFor(User $user): array
    {
        return MailMessage::where('user_id', $user->id)
            ->orderByDesc('date_ms')
            ->get()
            ->map(fn (MailMessage $m) => $m->toClient())
            ->values()
            ->all();
    }

    /** Adds the welcome + training messages the first time a user opens the inbox. */
    private function seedIfNeeded(User $user): void
    {
        if ($user->mailbox_seeded) {
            return;
        }

        DB::transaction(function () use ($user) {
            $fresh = User::whereKey($user->id)->lockForUpdate()->first();
            if (! $fresh || $fresh->mailbox_seeded) {
                return;
            }

            $now = $this->nowMs();
            $min = 60000;
            $hour = 60 * $min;
            $day = 24 * $hour;

            $rows = [
                [
                    'folder' => 'inbox', 'from_name' => 'ShecureInbox Account Team (fictional sender)',
                    'from_email' => 'accounts@shecureinbox-example.test',
                    'subject' => 'Action requested: review your account',
                    'body' => implode("\n", [
                        'Hello,',
                        'This example message asks you to review an account through a link. In real life, unexpected account requests should be checked carefully before taking action.',
                        "Before clicking a link, inspect the sender's address, check the destination, and verify the request through an official channel you already trust.",
                    ]),
                    'date_ms' => $now - 5 * $min, 'starred' => false, 'is_read' => false, 'training' => true,
                ],
                [
                    'folder' => 'inbox', 'from_name' => 'ShecureInbox Training',
                    'from_email' => 'welcome@shecureinbox.training',
                    'subject' => 'Welcome to the email-awareness exercise',
                    'body' => implode("\n", [
                        'Welcome!',
                        'This inbox works like a normal mail client: you can star, snooze, archive, delete, report spam and send messages.',
                        'Open each message and decide whether it is safe, just like you would in your real inbox.',
                    ]),
                    'date_ms' => $now - 3 * $hour, 'starred' => true, 'is_read' => false, 'training' => false,
                ],
                [
                    'folder' => 'spam', 'from_name' => 'Prize Center (fictional)',
                    'from_email' => 'winner@prizes-example.test',
                    'subject' => 'You have been selected!!!',
                    'body' => implode("\n", [
                        'Congratulations! Claim your imaginary prize now.',
                        'Tip: unexpected prizes are a classic red flag.',
                    ]),
                    'date_ms' => $now - $day, 'starred' => false, 'is_read' => true, 'training' => false,
                ],
            ];

            foreach ($rows as $row) {
                MailMessage::create($row + ['user_id' => $user->id, 'to_email' => $user->email]);
            }

            $fresh->forceFill(['mailbox_seeded' => true])->save();
        });

        $user->mailbox_seeded = true;
    }

    private function nowMs(): int
    {
        return (int) floor(microtime(true) * 1000);
    }
}