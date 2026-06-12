<?php

namespace App\Helpers;

use Google\Client as Google_Client;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Storage;
use App\Models\Admin;

class Helper
{
    public static function redirectFunction($route, $notification)
    {
        return Redirect::route($route)->with($notification);
    }
    
    public static function responseFunction($status, $code, $msg, $data, $responseCode)
    {
        $response = ['status' => $status, 'status_code' => $code, 'message' => $msg,'data'=>$data];
        if (! is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $responseCode);
    }
    
    public static function errorResponseFunction($status, $code, $msg, $data, $responseCode)
    {
        $response = ['status' => $status, 'status_code' => $code, 'errors' => $msg];
        if (! is_null($data)) {
            $response['data'] = $data;
        }

        return response()->json($response, $responseCode);
    }
    
    public static function checkHeaders($token){
        if (empty($token) || $token !== 'e0271afd8a3b8257af70deacee4') {
            return self::responseFunction(false, 422 , empty($token) ? 'Header Authorization is required'  
            : 'Authorization Token is Incorrect', null, 422);
        }
        
        return true;
    }

    public static function validationResponse($validateUser, $code)
    {
        return response()->json([
            'status' => false,
            'status_code' => $code,
            'message' => $validateUser->errors()->first()
        ], 400);

    }
    
    public static function generateToken($user)
    {
        if ($user) {
            return $user->createToken('logitrade')->plainTextToken;
        }
        return null;
    }
    
    public static function getApplicationCharge(){
        
        $admin = Admin::value('app_charge');
        return $admin;
    }

    public static function getCommonData($title, $headingTitle = null, $button = null)
    {
        return [
            'title' => $title,
            'heading_title' => $headingTitle ?? $title,
            'button' => $button,
        ];
    }
    
    public static function handleFileUpload($request, $fileKey, $storagePath, $existingPath = null)
    {
        if ($request->hasFile($fileKey)) {
            $file = $request->file($fileKey);
            $fileName = time() . '.' . $file->getClientOriginalExtension();
            $file->storeAs($storagePath, $fileName, 'public');

            return "storage/$storagePath/$fileName";
        }

        return $existingPath;
    }
    

    /* --- generate access token for firebase --- */
    private static $firebaseCredentialsPath;

    public static function init()
    {
        self::$firebaseCredentialsPath = storage_path('app/service-account-file.json');
    }

    // public function __construct()
    // {
    //     $this->firebaseCredentialsPath = storage_path('app/service-account-file.json');
    // }

    private static function getAccessToken()
    {
        $client = new Google_Client;
        $client->setAuthConfig(self::$firebaseCredentialsPath);
        $client->addScope('https://www.googleapis.com/auth/firebase.messaging');
        $client->useApplicationDefaultCredentials();

        $accessToken = $client->fetchAccessTokenWithAssertion()['access_token'];

        return $accessToken;
    }

    // push notification
    public static function PushNotification($tokens, $msg)
    {
        try {
            self::init(); // Ensure the credentials path is set
            $accessToken = self::getAccessToken();

            foreach($tokens as $token) {
                $json_data = [
                    'message' => [
                        'token' => $token,
                        'notification' => [
                            'title' => $msg['title'],
                            'body'  => $msg['body'],
                        ],
                        'data' => $msg,
                    ],
                ];
                
                $data = json_encode($json_data);
                $url = 'https://fcm.googleapis.com/v1/projects/riepluse-66b88/messages:send';
                $headers = [
                    'Content-Type:application/json',
                    'Authorization:Bearer '.$accessToken,
                ];
                
                $ch = curl_init();
                curl_setopt($ch, CURLOPT_URL, $url);
                curl_setopt($ch, CURLOPT_POST, true);
                curl_setopt($ch, CURLOPT_HTTPHEADER, $headers);
                curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
                curl_setopt($ch, CURLOPT_SSL_VERIFYHOST, 0);
                curl_setopt($ch, CURLOPT_SSL_VERIFYPEER, false);
                curl_setopt($ch, CURLOPT_POSTFIELDS, $data);
                $result = curl_exec($ch);
                
                if ($result === false) {
                    exit('Oops! FCM Send Error: '.curl_error($ch));
                }
                curl_close($ch);
            
                return $result;
            }
        } catch (\Exception $e) {
            return false;
        }

    }
    
    public static function checkProfileCompletion($user)
    {
        if ($user->personalInformation()->count() === 0) {
            return 'Personal Information is incomplete';
        } elseif ($user->vehicleDetails()->count() === 0) {
            return 'Vehicle details are incomplete';
        } elseif ($user->account_type === 'Business Account' && $user->businessInformation()->count() === 0) {
            return 'Business information is incomplete';
        } elseif (is_null($user->operating_area)) {
            return 'Operating area is incomplete';
        } elseif ($user->status == 0) {
            return 'Your profile is updated successfully, please wait for administration approval.';
        } else {
            return 'Profile updated successfully!';
        }
    }
    
    public static function saveBase64Image($base64String, $folderPath)
    {
        if (empty($base64String)) {
            return null;
        }
        
        // If the string doesn't have the data URI prefix, we'll add it assuming it's JPEG
        if (!preg_match('/^data:image\/(\w+);base64,/', $base64String)) {
            $base64String = 'data:image/jpeg;base64,' . $base64String;
        }
        
        // Extract image type and data
        preg_match('/^data:image\/(\w+);base64,/', $base64String, $matches);
        $type = strtolower($matches[1] ?? 'jpeg');
        $data = substr($base64String, strpos($base64String, ',') + 1);
        
        // Validate image type
        if (!in_array($type, ['jpg', 'jpeg', 'png', 'gif'])) {
            throw new \Exception('Invalid image type');
        }
        
        $imageData = base64_decode($data);
        if ($imageData === false) {
            throw new \Exception('base64_decode failed');
        }
        
        $fileName = uniqid() . '.' . $type;
        $path = $folderPath . '/' . $fileName;
        
        Storage::disk('public')->put($path, $imageData);
        
        return 'public/storage/'.$path;
    }
}
