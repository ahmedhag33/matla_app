<?php

use App\Models\Program;
use App\Models\ProgramBroadcastDays;
use App\Service\Enum\BroadcastDay;
use App\Service\Enum\BroadcastMode;
use App\Service\Enum\BroadcastSchedule;
use App\Service\Enum\ProgramStatus;
use App\Service\Enum\SegmentType;
use App\Service\Enum\TaskEnum;
use App\Service\Secure\PasswordGenerator;
use Carbon\Carbon;
use GuzzleHttp\Client;
use GuzzleHttp\Psr7\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Mcamara\LaravelLocalization\Facades\LaravelLocalization;
/*---------------------------------
| Create Custom Helper Function
------------------------------------*/

if (!function_exists('getCurrentLanguage')) {

    /**
     * get current language use in appliaction
     *
     * @return string
     */
    function getCurrentLanguage()
    {
        $lang = LaravelLocalization::getCurrentLocale();
        return $lang;
    }
}

if (!function_exists('getIPAddress')) {

    /**
     * get ip address
     *
     * @return string
     */
    function getIPAddress()
    {
        if (isset($_SERVER['SERVER_ADDR'])) {
            $clientIP = $_SERVER['SERVER_ADDR'];
        }
        return $clientIP;
    }
}

if (!function_exists('getCurrentTime')) {

    /**
     * get currenttime
     *
     * @return string
     */
    function getCurrentTime()
    {
        $Carbon = new Carbon();
        $time = $Carbon->toTimeString();
        return $time;
    }
}
if (!function_exists('getCurrentDate')) {
    /**
     * get currentdate
     *
     * @return string
     */
    function getCurrentDate()
    {
        $Carbon = new Carbon();
        $date = $Carbon->toDateString();
        return $date;
    }
}

if (!function_exists('getURLLocalization')) {

    /**
     * GetURLLocalization
     *
     * @return string
     */
    function getURLLocalization($lang)
    {
        return LaravelLocalization::getLocalizedURL($lang);
    }
}

if (!function_exists('getAttributesWithCurrentLanguage')) {
    /**
     * get attributes with currentLanguage
     *
     * @return array
     */
    function getAttributesWithCurrentLanguage(array $fillable)
    {
        $result = [];
        $dash = '_';
        //$lang = GetCurrentLanguage();
        $lang = app()->getLocale();

        $array = array_filter($fillable, function ($value) {
            $result = strpos($value, '_ar');
            $result .= strpos($value, '_en');
            return $result == false;
        });

        foreach ($fillable as $value) {

            if (strstr($value, $dash . $lang)) {
                $replace_value = substr($value, 0, -3);
                $getvaluewithlang = $replace_value . $dash . $lang . ' as ' . $replace_value;
                $result[] = $getvaluewithlang;
                $select = array_merge($array, $result);
            }
        }
        return $select;
    }
}
if (!function_exists('uploads')) {
    /**
     * upload file to Storage
     *
     * @param $file , $path , $name is null
     *
     * return file name
     */
    function uploads($file, $path, $name = null)
    {
        $fileName = uniqid() . '-' . str_replace(' ', '-', $name) . '.' . $file->extension();
        Storage::disk('public')->put($path . $fileName, File::get($file));
        return $fileName;
    }
}

if (!function_exists('updateUpload')) {
    /**
     * upload file with update to Storage
     *
     * @param $file , $path , $filename
     *
     * return file name
     */
    function updateUpload($file, $fileName, $path)
    {
        Storage::disk('public')->put($path . $fileName, File::get($file));
        return $fileName;
    }
}

if (!function_exists('deleteFile')) {
    /**
     * delete file to Storage
     *
     * @param $file , $path
     *
     * return file name
     */
    function deleteFile($path, $fileName)
    {
        Storage::delete('public/images/' . $path . $fileName);
    }
}

if (!function_exists('fileSize')) {

    /**
     * get filesize
     *
     * @param $file , $precision
     *
     * return size
     */
    function fileSize($file, $precision = 2)
    {
        $size = $file->getSize();

        if ($size > 0) {
            $size = (int) $size;
            $base = log($size) / log(1024);
            $suffixes = array(' bytes', ' KB', ' MB', ' GB', ' TB');
            return round(pow(1024, $base - floor($base)), $precision) . $suffixes[floor($base)];
        }

        return $size;
    }
}

if (!function_exists('uploadWithOutStorage')) {
    /**
     * upload file WithOut Storage
     *
     * @param $file , $path , $name is null
     *
     * return file name
     */
    function uploadWithOutStorage($exe, $file)
    {

        $file_name = 'file-' . time() . uniqid() . '.' . $file->getClientOriginalExtension();
        $route = public_path($exe);
        $file->move($route, $file_name);
        return $file_name;
    }
}
if (!function_exists('dateFormat')) {
    /**
     * Method DateFormat
     *
     * @param mixed $date
     *
     * @return string
     */
    function dateFormat($date)
    {
        $newdate = date("d/m/Y", strtotime($date));

        return $newdate;
    }
}
if (!function_exists('timeFormat')) {
    /**
     * Method TimeFormat
     *
     * @param mixed $time
     *
     * @return string
     */
    function timeFormat($time)
    {
        $time = date('h:i A', strtotime($time));

        $arrEn = ['AM', 'PM'];

        $arrAr = ['صباحا', 'مساءأ'];

        if (GetCurrentLanguage() == 'ar') {
            $time = str_replace($arrEn, $arrAr, $time);
        }
        return $time;
    }
}
if (!function_exists('durationTime')) {
    /**
     * Method DurationTime
     *
     * @param mixed $time1
     *
     * @param mixed $time2
     *
     * @return string
     */
    function durationTime($time1, $time2)
    {
        $time1 = new DateTime($time1);

        $time2 = new DateTime($time2);

        $interval = $time1->diff($time2);
        if (GetCurrentLanguage() == 'ar') {

            $duration = $interval->format('%h ساعات %i دقيقة');

            $duration = str_replace("1 ساعات", "ساعة", $duration);

            $duration = str_replace("2 ساعات", "ساعتين", $duration);

            $duration = str_replace("0 ساعات", "", $duration);

            $duration = str_replace(" 2 دقيقة", "دقيتين", $duration);

            $duration = str_replace(" 1 دقيقة", "دقيقة", $duration);

            $duration = str_replace(" 4 دقيقة", "4 دقائق", $duration);

            $duration = str_replace(" 5 دقيقة", "5 دقائق", $duration);

            $duration = str_replace(" 6 دقيقة", "6 دقائق", $duration);

            $duration = str_replace(" 7 دقيقة", "7 دقائق", $duration);

            $duration = str_replace(" 8 دقيقة", "8 دقائق", $duration);

            $duration = str_replace(" 9 دقيقة", "9 دقائق", $duration);

            $duration = str_replace(" 10 دقيقة", "10 دقائق", $duration);

            $duration = str_replace(" 0 دقيقة", "", $duration);
        } else {
            $duration = $interval->format('%h hour %i min');

            $duration = str_replace(" 0 min", "", $duration);

            $duration = str_replace("0 hour", "", $duration);
        }
        return $duration;
    }
}
if (!function_exists('runTransaction')) {
    /**
     * Method RunTransaction
     *
     * @param callable $callback [explicite description]
     *
     * @return callable
     */
    function runTransaction(callable $callback)
    {
        DB::beginTransaction();

        try {
            $result = $callback();

            DB::commit();

            return $result;
        } catch (\Exception $e) {
            DB::rollBack();

            throw $e;
        }
    }
}
if (!function_exists('createHash')) {
    /**
     * Create Hash Password
     *
     * @param mixed $value
     *
     * @return string
     */
    function createHash($value)
    {
        return Hash::make($value);
    }
}
if (!function_exists('passwordGenerator')) {
    /**
     * Password Generator
     *
     * @return string
     */
    function passwordGenerator()
    {
        return (new PasswordGenerator())->generate();
    }
}
if (!function_exists('clientRequest')) {
    /**
     * PSR-7 request implementation.
     *
     * @param string                               $method  HTTP method
     *
     * @param string                  $uri     URI
     *
     * @param array<string, string|string[]>       $headers Request headers
     *
     * @param string|resource|null $body    Request body
     *
     * @param string                               $version Protocol version
     *
     * @return object
     */
    function clientRequest(string $method, $uri, array $headers = [], $body = null, string $version = '1.1')
    {
        return (new Request($method, $uri, $headers, $body));
    }
}
if (!function_exists('client')) {
    /**
     * Method Client
     *
     * @return object
     */
    function client(array $config = [])
    {
        return (new Client($config));
    }
}
if (!function_exists('lastUrl')) {
    /**
     * Method LastUrl
     *
     * @param mixed $param
     *
     * @return string
     */
    function lastUrl($param = 'is_verify=0')
    {
        $url = session()->pull('url.intended');
        // check if url is null
        if (!$url) {
            return route('index-page') . '?' . $param;
        }
        // add separator
        $separator = str_contains($url, '?') ? '&' : '?';
        // retrun route
        return $url . $separator . $param;
    }
}
if (!function_exists('createToken')) {
    /**
     * Gentrate Token
     *
     * @param $length $length [explicite description]
     *
     * @return string
     */
    function createToken($length)
    {
        return str()->random($length);
    }
}
if (!function_exists('current_workspace')) {
    /**
     * Get Current Workspace
     *
     * @return object|null
     */
    function current_workspace()
    {
        return app()->bound('current_workspace') ? app('current_workspace') : null;
    }
}
if (!function_exists('broadcastDays')) {
    /**
     * Get Broadcast Days
     *
     * @return array
     */
    function broadcastDays()
    {
        return [
            BroadcastDay::SUNDAY->value => __('sunday'),
            BroadcastDay::MONDAY->value => __('monday'),
            BroadcastDay::TUESDAY->value => __('tuesday'),
            BroadcastDay::WEDNESDAY->value => __('wednesday'),
            BroadcastDay::THURSDAY->value => __('thursday'),
            BroadcastDay::FRIDAY->value => __('friday'),
            BroadcastDay::SATURDAY->value => __('saturday')
        ];
    }
}
if (!function_exists('broadcastMode')) {
    /**
     * Get Broadcast Mode
     *
     * @return array
     */
    function broadcastMode()
    {
        return [
            BroadcastMode::LIVE->value => __('live'),
            BroadcastMode::RECORDED->value => __('recorded')
        ];
    }
}
if (!function_exists('broadcastSchedule')) {
    /**
     * Get Broadcast Schedule
     *
     * @return array
     */
    function broadcastSchedule()
    {
        return [
            BroadcastSchedule::DAILY->value => __('daily'),
            BroadcastSchedule::WEEKLY->value => __('weekly'),
            BroadcastSchedule::MONTHLY->value => __('monthly')
        ];
    }
}
if (!function_exists('broadcastStatus')) {
    /**
     * Get Broadcast Status
     *
     * @return array
     */
    function broadcastStatus()
    {
        return [
            ProgramStatus::ACTIVE->value => __('active'),
            ProgramStatus::PENDING->value => __('pending'),
            ProgramStatus::INACTIVE->value => __('inactive')
        ];
    }
}
if (!function_exists('defaultEpisodeDurationHours')) {
    /**
     * Get Default Episode Duration
     *
     * @return string
     */
    function defaultEpisodeDurationHours(): array
    {
        return range(1, 10);
    }
}
if (!function_exists('defaultEpisodeDurationMinutes')) {
    /**
     * Get Default Episode Duration Minutes
     *
     * @return array
     */
    function defaultEpisodeDurationMinutes(): array
    {
        return range(0, 60);
    }
}
if (!function_exists('workspaceURL')) {
    /**
     * Get Workspace URL
     *
     * @return string|null
     */
    function workspaceURL(string $workspaceSlug, array $route)
    {
        return config('app.url') . '/' . $workspaceSlug . '/workspace/' . implode('/', $route);
    }
}
if (!function_exists('create_hours_to_minutes')) {
    /**
     * Convert hours to minutes
     *
     * @param int $hours
     * @return int
     */
    function create_hours_to_minutes(int $hours): int
    {
        return $hours * 60;
    }
}
if (!function_exists('create_all_duration_minutes')) {
    /**
     * Convert hours and minutes to total minutes
     *
     * @param int $hours
     * @param int $minutes
     * @return int
     */
    function create_all_duration_minutes(int $hours, int $minutes): int
    {
        return create_hours_to_minutes($hours) + $minutes;
    }
}
if (!function_exists('create_duration_in_hours_and_minutes')) {
    /**
     * Convert total minutes to hours and minutes
     *
     * @param int $totalMinutes
     * @return string
     */
    function create_duration_in_hours_and_minutes(int $totalMinutes): string
    {
        $hours = intdiv($totalMinutes, 60);
        // Calculate remaining minutes after extracting hours
        $minutes = $totalMinutes % 60;
        // Return formatted string as "Xh Ym"
        return $hours . '  ' . __('Hour') . '  ' . $minutes . '  ' . __('Minute');
    }
}
if (!function_exists('create_duration_in_hours_and_minutes_to_array')) {
    /**
     * Convert total minutes to hours and minutes array
     *
     * @param int $totalMinutes
     * @return array
     */
    function create_duration_in_hours_and_minutes_to_array(int $totalMinutes): array
    {
        $hours = intdiv($totalMinutes, 60);
        // Calculate remaining minutes after extracting hours
        $minutes = $totalMinutes % 60;
        // Return array with hours and minutes
        return ['hours' => $hours, 'minutes' => $minutes];
    }
}
if (!function_exists('daysEnums')) {
    /**
     * Get Days Enums
     *
     * @return array
     */
    function daysEnums(): array
    {
        return array_map(fn($day) => $day->value, BroadcastDay::cases());
    }
}
if (!function_exists('daysNotInprogram')) {
    /**
     * Get Days Not In Program
     *
     * @param array $programDays
     * @return array
     */
    function daysNotInprogram(array $programDays): array
    {
        return array_diff(daysEnums(), $programDays);
    }
}
if (!function_exists('programDays')) {
    /**
     * Get program days by program slug
     *
     * @param string $slug
     * @return array
     */
    function programDays($slug): array
    {
        $programDays = ProgramBroadcastDays::whereIn('program_id', Program::where('slug', $slug)->pluck('id'))->firstOrFail();
        // Get the days associated with the program
        $days = $programDays->pluck('day')->toArray();
        // Return days not in the program
        return daysNotInprogram($days);
    }
}
if (!function_exists('dateToFormatDB')) {
    /**
     * Convert a date to the format used in the database.
     *
     * @param string $date
     * @return string
     */
    function dateToFormatDB(string $date): string
    {
        return Carbon::parse($date)->format('Y-m-d');
    }
}
if (!function_exists('timeToFormatDB')) {
    /**
     * Convert a time to the format used in the database.
     *
     * @param string $time
     * @return string
     */
    function timeToFormatDB(string $time): string
    {
        return Carbon::parse($time)->format('H:i:s');
    }
}
if (!function_exists('dateToDay')) {
    /**
     * Convert a date to the day of the week.
     *
     * @param string $date
     * @return string
     */
    function dateToDay(string $date): string
    {
        return strtolower(Carbon::parse($date)->format('l'));
    }
}
if (!function_exists('convertArabicDateToDatabase')) {
    /**
     * Convert an Arabic date string to the database format (Y-m-d).
     *
     * @param string $value
     * @return string
     */
    function convertArabicDateToDatabase(string $value): string
    {
        if (str_starts_with($value, 'الإثنين')) {
            $value = 'الاثنين' . substr($value, strlen('الإثنين'));
        }
        $formatter = new \IntlDateFormatter(
            'ar_EG',
            \IntlDateFormatter::FULL,
            \IntlDateFormatter::NONE,
            'Africa/Cairo',
            \IntlDateFormatter::GREGORIAN,
            'EEEE، d MMMM yyyy'
        );
        // Parse the Arabic date string into a timestamp
        $timestamp = $formatter->parse($value);
        // Check if parsing was successful
        if ($timestamp === false) {
            throw new \InvalidArgumentException('Invalid Arabic date format.');
        }
        // Convert the timestamp to the database format (Y-m-d)
        return Carbon::createFromTimestamp($timestamp, 'Africa/Cairo')
            ->format('Y-m-d');
    }
}
if (!function_exists('convertArabicTimeToDatabase')) {
    /**
     * Convert an Arabic time string to the database format (H:i:s).
     *
     * @param string $value
     * @return string
     */
    function convertArabicTimeToDatabase(string $value): string
    {
        $formatter = new IntlDateFormatter(
            'ar_EG',
            IntlDateFormatter::NONE,
            IntlDateFormatter::SHORT,
            'Africa/Cairo',
            IntlDateFormatter::GREGORIAN,
            'h:mm a'
        );
        // Parse the Arabic time string into a timestamp
        $timestamp = $formatter->parse($value);
        // Check if parsing was successful
        if ($timestamp === false) {
            throw new InvalidArgumentException('Invalid Arabic time format.');
        }
        // Convert the timestamp to the database format (H:i:s)
        return date('H:i:s', $timestamp);
    }
}
if (!function_exists('convertArabicDateTimeToDatabase')) {
    /**
     * Convert an Arabic date and time string to the database format (Y-m-d H:i:s).
     *
     * @param string $value
     * @return string
     */
    function convertArabicDateTimeToDatabase(string $value): string
    {
        if (str_starts_with($value, 'الإثنين')) {
            $value = 'الاثنين' . substr($value, strlen('الإثنين'));
        }
        $formatter = new IntlDateFormatter(
            'ar_EG',
            IntlDateFormatter::FULL,
            IntlDateFormatter::SHORT,
            'Africa/Cairo',
            IntlDateFormatter::GREGORIAN,
            'EEEE، d MMMM yyyy h:mm a'
        );
        // Parse the Arabic date and time string into a timestamp
        $timestamp = $formatter->parse($value);
        // Check if parsing was successful
        if ($timestamp === false) {
            throw new InvalidArgumentException('Invalid Arabic date and time format.');
        }
        // Convert the timestamp to the database format (Y-m-d H:i:s)
        return Carbon::createFromTimestamp($timestamp, 'Africa/Cairo')
            ->format('Y-m-d H:i:s');
    }
}
if (!function_exists('formatArabicDateTime')) {
    /**
     * Format a date and time string into Arabic date and time components.
     *
     * @param string $value
     * @return array
     */
    function formatArabicDateTime(string $value): array
    {
        $date = Carbon::parse($value)->locale('ar');

        $arabicDigits = [
            '0' => '٠',
            '1' => '١',
            '2' => '٢',
            '3' => '٣',
            '4' => '٤',
            '5' => '٥',
            '6' => '٦',
            '7' => '٧',
            '8' => '٨',
            '9' => '٩',
        ];

        $airDate = $date->translatedFormat('l، j F Y');

        $airTime = $date->format('h:i');
        $period = $date->hour < 12 ? 'ص' : 'م';

        return [
            'air_date' => strtr($airDate, $arabicDigits),
            'air_time' => strtr($airTime, $arabicDigits) . ' ' . $period,
        ];
    }
}
if (!function_exists('routeWorkspace')) {
    /**
     * Generate a workspace route URL.
     *
     * @param string $name
     * @param array $parameters
     * @return string
     */
    function routeWorkspace(string $name, array $parameters = []): string
    {
        $slug = request()->route('slug');
        // Merge the workspace slug into the route parameters
        $parameters = array_merge(['slug' => $slug], $parameters);
        // Generate the route with the merged parameters
        return route($name, $parameters);
    }
}
if (!function_exists('routeDetailsProgram')) {
    /**
     * Generate a route URL for program details.
     *
     * @param array $parameters
     * @return string
     */
    function routeDetailsProgram(string $name, array $parameters = []): string
    {
        $slug = request()->route('slug');
        // Get the program slug from the route
        $programSlug = request()->route('programSlug');
        // Merge the workspace slug and program slug into the route parameters
        $parameters = array_merge(['slug' => $slug, 'programSlug' => $programSlug], $parameters);
        // Generate the route with the merged parameters
        return route($name, $parameters);
    }
}
if (!function_exists('segmentTypes')) {
    /**
     * Get the list of segment types.
     *
     * @return array
     */
    function segmentTypes(): array
    {
        return [
            SegmentType::OPENING->value => __('opening'),
            SegmentType::NEWS->value => __('news'),
            SegmentType::REPORT->value => __('report'),
            SegmentType::ANALYSIS->value => __('analysis'),
            SegmentType::INTERVIEW->value => __('interview'),
            SegmentType::LIVE_CALL->value => __('live_call'),
            SegmentType::STATISTICS->value => __('statistics'),
            SegmentType::BREAK ->value => __('break'),
            SegmentType::CLOSING->value => __('closing'),
        ];
    }
}
if (!function_exists('requirementTypes')) {
    /**
     * Get the list of requirement types.
     *
     * @return array
     */
    function requirementTypes(): array
    {
        return [
            'ready_script' => __('ready script'),
            'documented_sources' => __('documented sources'),
            'supporting_images' => __('supporting images'),
        ];
    }
}
if (!function_exists('tasksStatusToArray')) {
    /**
     * Get the list of task statuses.
     *
     * @return array
     */
    function tasksStatusToArray(): array
    {
        return [
            TaskEnum::PENDING->value => __('Pending'),
            TaskEnum::IN_PROGRESS->value => __('In Progress'),
            TaskEnum::COMPLETED->value => __('Completed'),
        ];
    }
}
if (!function_exists('tasksStatus')) {
    /**
     * Get the list of tasks.
     *
     * @return array
     */
    function tasksStatus(): array
    {
       return TaskEnum::options();
    }
}
