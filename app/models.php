<?php
/**
 * Model aplikasi — versi PHP native dari model Laravel yang lama.
 * Relasi dideklarasikan di $relationMap dengan format:
 *   'namaRelasi' => ['one'|'many', ClassTarget::class, 'kolomLokal', 'kolomTarget']
 */

class Mahasiswa extends Model
{
    public const TABLE = 'mahasiswa';

    /** Alias kolom agar view lama ($user->name / $user->avatar) tetap jalan. */
    public function __get(string $key): mixed
    {
        $alias = [
            'name'   => 'nama',
            'avatar' => 'foto_profil',
        ];

        return parent::__get($alias[$key] ?? $key);
    }

    public static function byEmail(string $email): ?static
    {
        return static::firstWhere('email', $email);
    }

    public static function byUserId(int $userId): ?static
    {
        return static::firstWhere('user_id', $userId);
    }
}

class User extends Model
{
    public const TABLE = 'users';

    protected static array $relationMap = [
        'mahasiswa' => ['one', Mahasiswa::class, 'id', 'user_id'],
    ];

    public function __get(string $key): mixed
    {
        if ($key === 'mahasiswa') {
            return $this->getRelation('mahasiswa');
        }

        // Status online dihitung dari heartbeat 5 menit terakhir.
        if ($key === 'is_currently_online') {
            $last = $this->attributes['last_seen'] ?? null;

            return (int) ($this->attributes['is_online'] ?? 0) === 1
                && $last !== null
                && strtotime((string) $last) > time() - 300;
        }

        // Foto profil ada di tabel mahasiswa; tampilkan lewat $user->avatar.
        if ($key === 'avatar') {
            $mhs = $this->getRelation('mahasiswa');

            return $mhs?->foto_profil;
        }

        return parent::__get($key);
    }
}

class CommunityPost extends Model
{
    public const TABLE = 'community_posts';

    protected static array $relationMap = [
        'user'               => ['one', User::class, 'user_id', 'id'],
        'likes'              => ['many', CommunityPostLike::class, 'id', 'post_id'],
        'comments'           => ['many', CommunityPostComment::class, 'id', 'post_id'],
        'savedBy'            => ['many', SavedPost::class, 'id', 'post_id'],
        'studyGroupMembers'  => ['many', StudyGroupMember::class, 'id', 'post_id'],
        'eventParticipants'  => ['many', EventParticipant::class, 'id', 'post_id'],
        'groupConversation'  => ['one', GroupConversation::class, 'id', 'study_group_post_id'],
        'groupMessages'      => ['many', GroupMessage::class, 'id', 'group_conversation_id'],
    ];

    public function __get(string $key): mixed
    {
        $relations = ['user', 'likes', 'comments', 'savedBy', 'studyGroupMembers', 'eventParticipants', 'groupConversation', 'groupMessages'];

        return in_array($key, $relations, true) ? $this->getRelation($key) : parent::__get($key);
    }

    /** Apakah pengguna ini sudah menyukai postingan? */
    public function isLikedBy(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return (int) Database::value(
            'SELECT COUNT(*) FROM community_post_likes WHERE post_id = ? AND user_id = ?',
            [$this->id, $userId]
        ) > 0;
    }

    /** Apakah postingan sudah disimpan pengguna ini? */
    public function isSavedBy(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return (int) Database::value(
            'SELECT COUNT(*) FROM saved_posts WHERE post_id = ? AND user_id = ?',
            [$this->id, $userId]
        ) > 0;
    }

    /** Apakah pengguna ini sudah bergabung (study group) atau terdaftar (event)? */
    public function isJoinedBy(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        if ($this->category === 'event') {
            return (int) Database::value(
                'SELECT COUNT(*) FROM event_participants WHERE post_id = ? AND user_id = ?',
                [$this->id, $userId]
            ) > 0;
        }

        return (int) Database::value(
            'SELECT COUNT(*) FROM study_group_members WHERE post_id = ? AND user_id = ?',
            [$this->id, $userId]
        ) > 0;
    }
}

class CommunityPostLike extends Model
{
    public const TABLE = 'community_post_likes';

    protected static array $relationMap = [
        'user' => ['one', User::class, 'user_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'user' ? $this->getRelation('user') : parent::__get($key);
    }
}

class CommunityPostComment extends Model
{
    public const TABLE = 'community_post_comments';

    protected static array $relationMap = [
        'user' => ['one', User::class, 'user_id', 'id'],
        'post' => ['one', CommunityPost::class, 'post_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return in_array($key, ['user', 'post'], true) ? $this->getRelation($key) : parent::__get($key);
    }
}

class SavedPost extends Model
{
    public const TABLE = 'saved_posts';
}

class StudyGroupMember extends Model
{
    public const TABLE = 'study_group_members';

    protected static array $relationMap = [
        'user' => ['one', User::class, 'user_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'user' ? $this->getRelation('user') : parent::__get($key);
    }
}

class EventParticipant extends Model
{
    public const TABLE = 'event_participants';

    protected static array $relationMap = [
        'user' => ['one', User::class, 'user_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'user' ? $this->getRelation('user') : parent::__get($key);
    }
}

class Conversation extends Model
{
    public const TABLE = 'conversations';

    protected static array $relationMap = [
        'messages' => ['many', Message::class, 'id', 'conversation_id'],
    ];

    protected static array $extraRelations = [
        'userOne' => 'one',
        'userTwo' => 'one',
    ];

    public function __get(string $key): mixed
    {
        if ($key === 'messages') {
            $messages = $this->getRelation('messages');
            usort($messages, fn($a, $b) => strcmp((string) $a->created_at, (string) $b->created_at));

            return collect($messages);
        }

        if ($key === 'userOne') {
            return User::find($this->user_one_id);
        }

        if ($key === 'userTwo') {
            return User::find($this->user_two_id);
        }

        return parent::__get($key);
    }
}

class Message extends Model
{
    public const TABLE = 'messages';

    protected static array $relationMap = [
        'sender' => ['one', User::class, 'sender_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'sender' ? $this->getRelation('sender') : parent::__get($key);
    }
}

class Notification extends Model
{
    public const TABLE = 'notifications';

    protected static array $relationMap = [
        'sender' => ['one', User::class, 'sender_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'sender' ? $this->getRelation('sender') : parent::__get($key);
    }
}

class Material extends Model
{
    public const TABLE = 'materials';

    protected static array $relationMap = [
        'user' => ['one', User::class, 'user_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'user' ? $this->getRelation('user') : parent::__get($key);
    }
}

class GroupConversation extends Model
{
    public const TABLE = 'group_conversations';

    protected static array $relationMap = [
        'members'  => ['many', GroupConversationMember::class, 'id', 'group_conversation_id'],
        'messages' => ['many', GroupMessage::class, 'id', 'group_conversation_id'],
        'groupMessages' => ['many', GroupMessage::class, 'id', 'group_conversation_id'],
    ];

    public function __get(string $key): mixed
    {
        if ($key === 'groupMessages') {
            $key = 'messages';
        }

        return in_array($key, ['members', 'messages', 'groupMessages'], true) ? $this->getRelation($key) : parent::__get($key);
    }

    /** Apakah pengguna admin grup ini? */
    public function isAdmin(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return (int) Database::value(
            'SELECT COUNT(*) FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ? AND role = "admin"',
            [$this->id, $userId]
        ) > 0;
    }

    /** Apakah pengguna anggota grup ini? */
    public function isMember(?int $userId): bool
    {
        if (!$userId) {
            return false;
        }

        return (int) Database::value(
            'SELECT COUNT(*) FROM group_conversation_members WHERE group_conversation_id = ? AND user_id = ?',
            [$this->id, $userId]
        ) > 0;
    }
}

class GroupConversationMember extends Model
{
    public const TABLE = 'group_conversation_members';

    protected static array $relationMap = [
        'user' => ['one', User::class, 'user_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'user' ? $this->getRelation('user') : parent::__get($key);
    }
}

class GroupMessage extends Model
{
    public const TABLE = 'group_messages';

    protected static array $relationMap = [
        'sender' => ['one', User::class, 'sender_id', 'id'],
    ];

    public function __get(string $key): mixed
    {
        return $key === 'sender' ? $this->getRelation('sender') : parent::__get($key);
    }
}

class StudyInvitation extends Model
{
    public const TABLE = 'study_invitations';
}

class LearningTopic extends Model
{
    public const TABLE = 'learning_topics';
}
