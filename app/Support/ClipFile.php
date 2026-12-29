<?php

namespace App\Support;

use Illuminate\Support\Str;
use Normalizer;

/**
 * Files of the free extracts (short_videos.video / .thumbnail) on the public disk.
 *
 * Two things are handled here so that no original file ever has to be renamed or replaced:
 *  - an accent can be stored as one character ("é") or two ("e" + accent). macOS treats both as the
 *    same file name, Linux does not, so files copied from a Mac answered 404 on the server;
 *  - the originals are camera exports of 20 to 107 MB. When a light copy exists in
 *    public/guest/video/extraits it is played instead (see README there).
 */
class ClipFile
{
    public const WEB_DIR = 'guest/video/extraits';

    /** The path as it is really written on the disk, or null when the file is missing. */
    public static function find(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        foreach (array_unique([$path, self::normalize($path, Normalizer::FORM_C), self::normalize($path, Normalizer::FORM_D)]) as $name) {
            if (is_file(self::disk($name))) {
                return $name;
            }
        }

        return null;
    }

    /** Address of a file on the public disk, with spaces and accents encoded. */
    public static function url(?string $path): ?string
    {
        if (blank($path)) {
            return null;
        }

        return asset('storage/'.implode('/', array_map('rawurlencode', explode('/', self::find($path) ?? $path))));
    }

    /** Address of the video to play: the light copy when there is one, otherwise the original. */
    public static function videoUrl(?string $path): ?string
    {
        $copy = self::webCopy($path);

        return $copy ? asset($copy) : self::url($path);
    }

    /**
     * Light copy of an original, named after it and its size in bytes, so that a new upload with the
     * same name is never replaced by an outdated copy.
     */
    public static function webCopy(?string $path): ?string
    {
        if (! $original = self::find($path)) {
            return null;
        }

        $copy = self::WEB_DIR.'/'.self::webCopyName($original, filesize(self::disk($original)));

        return is_file(public_path($copy)) ? $copy : null;
    }

    public static function webCopyName(string $path, int $bytes): string
    {
        return Str::slug(self::normalize(pathinfo($path, PATHINFO_FILENAME), Normalizer::FORM_C)).'-'.$bytes.'.mp4';
    }

    /**
     * Still picture for an extract: a clean photo taken from the session when there is one for this
     * thumbnail, otherwise the thumbnail itself. Uploading a new thumbnail in the admin always wins,
     * because the clean photos are named after the thumbnail they replace.
     *
     * @return array{src: string, small: string}|null
     */
    public static function poster(?string $thumbnail): ?array
    {
        if (blank($thumbnail)) {
            return null;
        }

        $clean = self::WEB_DIR.'/'.pathinfo($thumbnail, PATHINFO_FILENAME);
        if (is_file(public_path($clean.'.webp'))) {
            return ['src' => asset($clean.'.webp'), 'small' => asset((is_file(public_path($clean.'-640.webp')) ? $clean.'-640' : $clean).'.webp')];
        }

        if (! self::find($thumbnail)) {
            return null;
        }

        return ['src' => self::url($thumbnail), 'small' => self::url($thumbnail)];
    }

    /** Length in whole seconds, read once from the file and remembered. */
    public static function seconds(?string $path): ?int
    {
        $copy = self::webCopy($path);
        $original = self::find($path);
        $file = $copy ? public_path($copy) : ($original ? self::disk($original) : null);
        if (! $file) {
            return null;
        }

        $key = 'clip.seconds.'.md5($file.'|'.filesize($file).'|'.filemtime($file));
        $seconds = cache()->rememberForever($key, fn () => self::readMp4Seconds($file) ?? 0);

        return $seconds > 0 ? $seconds : null;
    }

    public static function clock(?int $seconds): ?string
    {
        return $seconds ? sprintf('%d:%02d', intdiv($seconds, 60), $seconds % 60) : null;
    }

    /** Reads the "mvhd" header of an MP4 without loading the file. */
    private static function readMp4Seconds(string $file): ?int
    {
        if (! $handle = @fopen($file, 'rb')) {
            return null;
        }

        try {
            $offset = 0;
            $end = filesize($file);

            while ($offset + 8 <= $end) {
                fseek($handle, $offset);
                $head = (string) fread($handle, 16);
                if (strlen($head) < 8) {
                    return null;
                }
                $size = unpack('N', $head)[1];
                $type = substr($head, 4, 4);
                $header = 8;
                if ($size === 1 && strlen($head) === 16) {
                    $size = unpack('J', substr($head, 8))[1];
                    $header = 16;
                }

                if ($type === 'moov') {
                    $offset += $header; // look inside
                    continue;
                }

                if ($type === 'mvhd') {
                    fseek($handle, $offset + $header);
                    $box = (string) fread($handle, 32);
                    $long = ord($box[0]) === 1;
                    $scale = unpack('N', substr($box, $long ? 20 : 12, 4))[1];
                    $length = $long ? unpack('J', substr($box, 24, 8))[1] : unpack('N', substr($box, 16, 4))[1];

                    return $scale > 0 ? (int) round($length / $scale) : null;
                }

                if ($size < $header) {
                    return null;
                }
                $offset += $size;
            }

            return null;
        } catch (\Throwable) {
            return null;
        } finally {
            fclose($handle);
        }
    }

    private static function disk(string $path): string
    {
        return storage_path('app/public/'.$path);
    }

    private static function normalize(string $text, int $form): string
    {
        return Normalizer::normalize($text, $form) ?: $text;
    }
}
