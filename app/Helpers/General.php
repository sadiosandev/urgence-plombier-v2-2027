<?php

use Carbon\Carbon;
use Ramsey\Uuid\Provider\Node\RandomNodeProvider;
use Ramsey\Uuid\Uuid;
use App\Models\User;
use App\Models\TodoList;
use App\Models\UserTodoListProgression;
use App\Models\CategoryTask;
use App\Models\StudentSpPayment;
use App\Models\Notification;
use App\Models\UserCategoryTaskProgression;
use Illuminate\Support\Facades\Config;
use GuzzleHttp\Client;
use SendinBlue\Client\Configuration;

function generateID()
{
    $id = Carbon::now()->timestamp . generateRandomString(5) . rand(0, 9999999);
    return strval($id);
}

function generateRandomString($length = 25)
{
    $characters = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ1234567890';
    $charactersLength = strlen($characters);
    $randomString = '';
    for ($i = 0; $i < $length; $i++) {
        $randomString .= $characters[rand(0, $charactersLength - 1)];
    }
    return $randomString;
}

/**
 * Generate password
 */
function generateStrongPassword($length = 9, $add_dashes = false, $available_sets = 'luds')
{
    $sets = array();
    if (strpos($available_sets, 'l') !== false)
        $sets[] = 'abcdefghjkmnpqrstuvwxyz';
    if (strpos($available_sets, 'u') !== false)
        $sets[] = 'ABCDEFGHJKMNPQRSTUVWXYZ';
    if (strpos($available_sets, 'd') !== false)
        $sets[] = '23456789';
    if (strpos($available_sets, 's') !== false)
        $sets[] = '!@#$%&*?';

    $all = '';
    $password = '';
    foreach ($sets as $set) {
        $password .= $set[array_rand(str_split($set))];
        $all .= $set;
    }

    $all = str_split($all);
    for ($i = 0; $i < $length - count($sets); $i++)
        $password .= $all[array_rand($all)];

    $password = str_shuffle($password);

    if (!$add_dashes)
        return $password;

    $dash_len = floor(sqrt($length));
    $dash_str = '';
    while (strlen($password) > $dash_len) {
        $dash_str .= substr($password, 0, $dash_len) . '-';
        $password = substr($password, $dash_len);
    }
    $dash_str .= $password;

    return $dash_str;
}

/**
 * Generate Unique ID
 */
function generateUniqueCode($limit)
{
    return substr(base_convert(sha1(uniqid(mt_rand())), 16, 36), 0, $limit);
}

function onRetreiveUserFullname($user_id)
{
    $user = User::findOrFail($user_id);
    return $user->first_name . ' ' . $user->last_name;
}

function storeFileFromRequest($request, $destinationFolderName, $inputFileName = 'fichier_path')
{
    $fichierName = time() . '.' . $request->getClientOriginalExtension();
    $path = $request->storeAs($destinationFolderName, $fichierName);

    return $path;
}

function getPublicUrlFile($path_file)
{


    if (file_exists(storage_path($path_file))) {

        return url('storage/' . $path_file);
    }
    return "https://via.placeholder.com/150";
}

function onStoreFile($file, $dirName)
{
    if ($file) {
        $extension = $file->getClientOriginalExtension();
        $randomString = Str::random(30);
        $filename = $randomString . '_' . time() . '.' . $extension;

        $destinationPathImg = public_path() . '/uploads/' . $dirName;
        if ($file->move($destinationPathImg, $filename)) {
            $path = '/uploads/' . $dirName . '/' . $filename;
            if (env('APP_ENV') == 'production') {
                return secure_url($path);
            }
            return url($path);
        } else {
            return null;
        }
    } else {
        return 'has no file';
    }
}

function create_uuid()
{
    $nodeProvider = new RandomNodeProvider();
    $clockSequence = 16383;
    return Uuid::uuid1($nodeProvider->getNode(), $clockSequence);
}

function createVerificationUrl($email, $user_id)
{
    $cryptable = create_uuid();
    $dataToken = ['email' => $email, 'user_id' => $user_id, 'auth_token' => $cryptable];
    // return $dataToken;
    $crypted = Crypt::encrypt($dataToken);
    $url = Config::get('app.frontend_base_url') . '/verify-email/fabricant/' . $crypted;
    $returnedData = collect();
    $returnedData->auth_token = $cryptable;
    $returnedData->token = $crypted;
    $returnedData->url = $url;
    return $returnedData;
    return $data = [
        'auth_token' =>  $cryptable,
        'token' => $crypted,
        'url' => $url
    ];
}

function verifyToken($verifyToken)
{
    $decrypt = Crypt::decrypt($verifyToken);
    $verify = User::where($decrypt);
    if ($verify->exists()) {
        $verify->update(['email_verified_at' => date('Y-m-d H:i:s')]);
        return 'done';
    }

    return 'nok';
}

function checkPermissions($permission_name)
{
    $permissions = auth('api')->user()->permissions->toArray();
    // dd($permissions);
    $id = array_search($permission_name, array_column($permissions, 'name'));
    if (!$id || (auth('api')->check() && auth('api')->user()->status != 'superadmin' && auth('api')->user()->status != 'admin')) {
        return 401;
    }
}

// function encryptFileContent($fileContent) {
//     $encryptionKey = config('app.APP_KEY');
//     return openssl_encrypt($fileContent, 'AES-256-CBC', base64_decode($encryptionKey), 0, substr(base64_decode($encryptionKey), 0, 16));
// }
function encryptFileContent($fileContent)
{
    // Retrieve the APP_KEY from the configuration
    $appKey = config('app.app_key');
    $prefix = 'base64:';
    // Remove the 'base64:' prefix if it exists
    if (strpos($appKey, $prefix) === 0) {
        $appKey = substr($appKey, strlen($prefix));
    }
    // Decode the base64-encoded encryption key
    $encryptionKey = base64_decode($appKey);

    // Generate a random IV (Initialization Vector)
    $iv = openssl_random_pseudo_bytes(16);

    // Encrypt the file content using AES-256-CBC encryption
    $encrypted = openssl_encrypt($fileContent, 'AES-256-CBC', $encryptionKey, OPENSSL_RAW_DATA, $iv);

    // Combine IV and encrypted content in a safe format
    $encryptedContent = base64_encode($iv) . ':' . base64_encode($encrypted);

    return $encryptedContent;
}

function dateToFrench($date, $format)
{
    $english_days = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    $french_days = array('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Vendredi', 'Samedi', 'Dimanche');
    $english_months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
    $french_months = array('Janvier', 'Février', 'Mars', 'Avril', 'Mai', 'Juin', 'Juillet', 'Août', 'Septembre', 'Octobre', 'Novembre', 'Décembre');
    return str_replace($english_months, $french_months, str_replace($english_days, $french_days, date($format, strtotime($date))));
}

function dateToEnglish($date, $format)
{
    // $english_days = array('Monday', 'Tuesday', 'Wednesday', 'Thursday', 'Friday', 'Saturday', 'Sunday');
    // $french_days = array('Lundi', 'Mardi', 'Mercredi', 'Jeudi', 'Jendredi', 'Samedi', 'Dimanche');
    // $english_months = array('January', 'February', 'March', 'April', 'May', 'June', 'July', 'August', 'September', 'October', 'November', 'December');
    // $french_months = array('janvier', 'février', 'mars', 'avril', 'mai', 'juin', 'juillet', 'août', 'septembre', 'octobre', 'novembre', 'décembre');
    return date($format, strtotime($date));
}

function calculCategoryProgress($user_id, $category_id)
{
    $category = CategoryTask::find($category_id);

    if (!empty($category)) {
        $completedCategoryTodos = $category->student_todo_task_by_type_etudiant_for_category()
            ->whereHas('student_task_todos', function ($query) use ($user_id) {
                $query->where('users.user_id', $user_id);
            })->count();

        $totalCategoryTodos = $category->student_todo_task_by_type_etudiant_for_category()->count();

        $categoryProgress = $totalCategoryTodos === 0 ? 0 : intval(($completedCategoryTodos / $totalCategoryTodos) * 100);

        $messageToShow = "Not started yet.. Ready to start 😏";

        if ($categoryProgress >= 1 && $categoryProgress <= 99) {
            $messageToShow = "You're nearly there, keep going 🤗";
        }
        if ($categoryProgress >= 100) {
            $messageToShow = "Well done, you completed your mission 🥳";
        }

        UserCategoryTaskProgression::updateOrCreate(
            ['user_id' => $user_id, 'category_task_id' => $category->id],
            ['progress_percentage' => $categoryProgress, 'message_toshow' => $messageToShow]
        );
    }
}

function calculProgress($user_id, $todo_list_id)
{

    $todo_list = TodoList::find($todo_list_id);

    if (!empty($todo_list)) {
        $totalTodos = $todo_list->todo_tasks_by_type_etudiants()->count();
        $savedTodos = $todo_list->userTaskTodos()->where('user_id', $user_id)->count();

        $progress = $totalTodos === 0 ? 0 : intval(($savedTodos / $totalTodos) * 100);

        UserTodoListProgression::updateOrCreate(
            ['user_id' => $user_id, 'todo_list_id' => $todo_list->id],
            ['progress_percentage' => $progress]
        );

        calculCategoryProgress($user_id, $todo_list->category_task_id);
    }
}

function redirectSuccessUrlForStudentSpPayment($student_sp_payment_id, $return_back_path)
{
    $student_sp_payment = StudentSpPayment::find($student_sp_payment_id);
    if (!empty($student_sp_payment)) {
        return redirect()->to(config('app.frontend_base_url') . '/' . $return_back_path . '?checkout_success=OK');
    }
}

function redirectFailedUrlForStudentSpPayment($student_sp_payment_id, $return_back_path)
{
    $student_sp_payment = StudentSpPayment::find($student_sp_payment_id);
    if (!empty($student_sp_payment)) {
        $student_sp_payment->forceDelete();
        return redirect()->to(config('app.frontend_base_url') . '/' . $return_back_path . '?checkout_success=NOK&cancelled_status=OK');
    }
}

function storeNewNotification($data)
{
    $notification = Notification::create($data);
    if ($notification) {
        return $notification;
    }
    return NULL;
}

function storeNewsletterSubscribe($lang, $email_address)
{
    $config = \SendinBlue\Client\Configuration::getDefaultConfiguration()->setApiKey('api-key', config('app.brevo_api_key'));

    $apiInstance = new \SendinBlue\Client\Api\ContactsApi(
        new \GuzzleHttp\Client(),
        $config
    );
    
    $frenchListId = 17;
    $englishListId = 18;

    $newData = array();
    $newData['email'] = $email_address;
    $newData['listIds'] = $lang == 'fr' ? [$frenchListId] : [$englishListId];
    
    try {
        $result = $apiInstance->createContact($newData);
        if($result['id']){
            // return $result['id'];
            // return response()->json([
            //     'success' => true,
            //     'data' => $result['id']
            // ], 200);
            return true;
        }
    } catch (\SendinBlue\Client\ApiException $e) {
        // return response()->json([
        //     'success' => false,
        //     'data' => json_decode($e->getResponseBody())
        // ], 201);
        return json_decode($e->getResponseBody())->message; // Contact already exist
    }
}
