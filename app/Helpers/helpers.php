<?php

use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;


if (!function_exists('isApiCall'))
{
    /**
     * Determines if request is an api call.
     *
     * If the request URI contains '/api/v'.
     *
     * @param Request $request
     * @return bool
     */
    function isApiCall()
    {
        return strpos(request()->getUri(), '/api/') !== false;
    }
}

if (!function_exists('isValidHttpStatus'))
{
    function isValidHttpStatus(int $code): bool
    {
        // thanks @James
        return array_key_exists($code, Response::$statusTexts);
    }
}

if (!function_exists('generateKey'))
{
    function generateKey($minlength = 20, $maxlength = 20, $uselower = true, $useupper = true, $usenumbers = true, $usespecial = false)
    {
        $charset = '';
        if ($uselower)
        {
            $charset .= "abcdefghijklmnopqrstuvwxyz";
        }
        if ($useupper)
        {
            $charset .= "ABCDEFGHIJKLMNOPQRSTUVWXYZ";
        }
        if ($usenumbers)
        {
            $charset .= "123456789";
        }
        if ($usespecial)
        {
            $charset .= "~@#$%^*()_+-={}|][";
        }
        if ($minlength > $maxlength)
        {
            $length = mt_rand($maxlength, $minlength);
        }
        else
        {
            $length = mt_rand($minlength, $maxlength);
        }
        $key = '';
        for ($i = 0; $i < $length; $i++)
        {
            $key .= $charset[(mt_rand(0, strlen($charset) - 1))];
        }
        return $key;
    }
}

if (!function_exists('showNotyf'))
{
    function showNotyf($message, $type = 'error', $duration = 2000, $x = 'center', $y = 'top')
    {
        $return =  notyf()
            ->duration($duration)
            ->ripple(true)
            ->translate(config()->get('app.locale'))
            ->position('x', $x)
            ->position('y', $y);

        if ($type == 'success')
        {
            $return = $return->addSuccess($message);
        }
        elseif ($type == 'info')
        {
            $return = $return->addInfo($message);
        }
        elseif ($type == 'danger')
        {
            $return = $return->addDanger($message);
        }
        else
        {
            $return = $return->addError($message);
        }

        return $return;
    }
}

if (!function_exists('getCurrentVersion'))
{
    /**
     * @return mixed
     */
    function getCurrentVersion()
    {
        if (config('app.is_version') == 'true')
        {
            $composerFile = file_get_contents('../composer.json');
            $composerData = json_decode($composerFile, true);

            return $composerData['version'];
        }
    }
}

if (!function_exists('getAvatarUrl'))
{
    /**
     * return avatar url.
     *
     * @return string
     */
    function getAvatarUrl()
    {
        return 'https://ui-avatars.com/api/';
    }
}

if (!function_exists('getRandomColor'))
{
    /**
     * return random color.
     *
     * @param  int  $userId
     * @return string
     */
    function getRandomColor($userId = 1)
    {
        $colors = ['329af0', 'fc6369', 'ffaa2e', '42c9af', '7d68f0'];
        $index = $userId % 5;

        return $colors[$index];
    }
}

if (!function_exists('getUserImageInitial'))
{
    /**
     * return avatar full url.
     *
     * @param  int  $userId
     * @param  string  $name
     * @return string
     */
    function getUserImageInitial($userId, $name)
    {
        return getAvatarUrl() . "?name=$name&size=100&rounded=true&color=fff&background=" . getRandomColor($userId);
    }
}

if (!function_exists('removeCommaFromNumbers'))
{
    /**
     * @param $number
     * @return string|string[]
     */
    function removeCommaFromNumbers($number)
    {
        return (gettype($number) == 'string' && !empty($number)) ? str_replace(',', '', $number) : $number;
    }
}

if (!function_exists('canAccessResource'))
{
    /**
     * @param  array  $models
     * @param  string  $columnName
     * @param  int  $id
     * @return bool
     */
    function canAccessResource($models, $columnName, $id)
    {
        foreach ($models as $model)
        {
            $result = $model::where($columnName, $id)->exists();
            if ($result)
            {
                return true;
            }
        }

        return false;
    }
}

if (!function_exists('getImagePath'))
{
    function getImagePath($path)
    {
        if (str_starts_with($path, 'http') || str_starts_with($path, 'https'))
        {
            return $path;
        }
        else
        {
            return url('/') . '/' . $path;
        }
    }
}

if (!function_exists('perPage'))
{
    /**
     * Return number of records per page.
     * Prioritizes the provided $per_page parameter, then 'limit' from request, and finally falls back to a default value.
     *
     * @param int|null $per_page Optional. The desired number of records per page.
     * @return int The number of records per page.
     */
    function perPage(int|null $per_page = null): int
    {
        // Validate and return $per_page if it's a positive integer
        if ($per_page && $per_page > 0)
        {
            return $per_page;
        }

        // Attempt to retrieve 'limit' from request and validate
        $requestLimit = request()->input('limit', 0);
        if (is_numeric($requestLimit) && $requestLimit > 0)
        {
            return (int) $requestLimit;
        }

        // Fallback to the default configuration value
        return config('defaults.records_per_page');
    }
}

if (!function_exists('exceptionMessage'))
{
    function exceptionMessage(string $message, Throwable $exception): string
    {
        return (App::environment('production')) ? $message : $exception->getMessage();
    }
}

if (!function_exists('bad_words'))
{
    function bad_words()
    {
        return [
            // Profanity - Core offensive terms
            "ass", "asshole", "bitch", "damn", "fuck", "fucking", "shit", "crap", "piss",

            // Profanity - Variations and intensifiers
            "bullshit", "dumbass", "jackass", "badass", "smartass", "dumbfuck", "motherfucker",
            "goddamn", "goddamnit", "damnit", "shitty", "fucked", "fucker", "bitching",
            "asshat", "dickhead", "shithead", "fuckface", "dipshit", "horseshit",

            // Sexual content - Explicit terms
            "cock", "dick", "pussy", "cunt", "penis", "vagina", "anal", "blowjob", "handjob",
            "masturbate", "orgasm", "cum", "ejaculate", "dildo", "vibrator", "porn", "porno",
            "pornography", "nude", "naked", "sex", "fucking", "screwing", "humping",

            // Sexual content - Slang and crude terms
            "boobs", "tits", "titty", "nipples", "cock", "dick", "prick", "schlong", "wang",
            "balls", "ballsack", "nutsack", "boner", "horny", "sexy", "slut", "whore",
            "hoe", "skank", "tramp", "hooker", "escort", "milf", "twat", "snatch",

            // Hate speech - Racial slurs (keeping major ones for detection)
            "nigger", "nigga", "chink", "gook", "spic", "wetback", "towelhead", "raghead",
            "kike", "beaner", "cracker", "honkey", "jap", "guido", "wop", "dago",
            "sand nigger", "jungle bunny", "porch monkey",

            // Hate speech - Other discriminatory terms
            "fag", "faggot", "dyke", "tranny", "retard", "nazi", "hitler",

            // Violence and threats
            "kill", "murder", "die", "death", "suicide", "rape", "raping", "rapist",

            // Drugs (major ones)
            "cocaine", "heroin", "meth", "crack", "weed", "marijuana", "cannabis", "ecstasy",
            "lsd", "mdma", "xanax", "adderall", "oxycontin", "fentanyl",

            // Body parts - crude references
            "anus", "butthole", "asscrack", "crotch", "genitals", "rectum",

            // Common variations and leetspeak
            // "f*ck", "sh*t", "b*tch", "d*mn", "a**", "f**k", "s**t", "b***h",
            "fuk", "shyt", "biatch", "azz", "phuck", "shiit", "fuq", "sht",
            "fck", "fk", "btch", "b!tch", "sh!t", "f!ck", "d@mn", "@ss",

            // Numbers/leetspeak variations
            "f0ck", "sh1t", "b1tch", "fuc|<", "shi7", "a55", "h3ll", "d4mn",

            // Inappropriate sexual acts (keeping major ones)
            "bukkake", "gangbang", "threesome", "orgy", "bdsm", "bondage", "fetish",
            "kinky", "domination", "submission", "sadism", "masochist",

            // Scatological
            "poop", "turd", "feces", "defecate", "urinate", "pee", "fart", "scat"
        ];
    }
}

if (!function_exists('formatPhoneNumber'))
{
    /**
     * Format phone number to E.164 format for Twilio.
     *
     * @param string $phoneNumber The phone number to format
     * @param string|null $countryCode The country code
     * @return string The formatted phone number
     */
    function formatPhoneNumber(string $phoneNumber, ?string $countryCode = null): string
    {
        // Remove any non-numeric characters
        $phoneNumber = preg_replace('/[^0-9]/', '', $phoneNumber);

        // Add + if it doesn't exist
        if (substr($phoneNumber, 0, 1) !== '+') {
            // If number doesn't start with country code, add it
            if ($countryCode && substr($phoneNumber, 0, strlen($countryCode)) !== $countryCode) {
                $phoneNumber = $countryCode . $phoneNumber;
            }

            $phoneNumber = '+' . $phoneNumber;
        }

        return $phoneNumber;
    }
}
