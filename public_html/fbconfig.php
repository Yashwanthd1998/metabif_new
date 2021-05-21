<?php
session_start();
// added in v4.0.0
require_once 'autoload.php';
require_once 'config1.php';
use Facebook\FacebookSession;
use Facebook\FacebookRedirectLoginHelper;
use Facebook\FacebookRequest;
use Facebook\FacebookResponse;
use Facebook\FacebookSDKException;
use Facebook\FacebookRequestException;
use Facebook\FacebookAuthorizationException;
use Facebook\GraphObject;
use Facebook\Entities\AccessToken;
use Facebook\HttpClients\FacebookCurlHttpClient;
use Facebook\HttpClients\FacebookHttpable;
// init app with app id and secret
FacebookSession::setDefaultApplication( '373619206890356','85fd499c85ab6cf34a941dec72d5ecfa' );
// login helper with redirect_uri
    $helper = new FacebookRedirectLoginHelper('https://metabif.com/fbconfig.php' );
try {
  $session = $helper->getSessionFromRedirect();
} catch( FacebookRequestException $ex ) {
  // When Facebook returns an error
} catch( Exception $ex ) {
  // When validation fails or other local issues
}
// see if we have a session
if ( isset( $session ) ) {
  // graph api request for user data
  $request = new FacebookRequest( $session, 'GET', '/me' );
  $response = $request->execute();
  // get response
  $graphObject = $response->getGraphObject();
         $fbid = $graphObject->getProperty('id');              // To Get Facebook ID
         $fbfullname = $graphObject->getProperty('name'); // To Get Facebook full name
        $femail = $graphObject->getProperty('email');    // To Get Facebook email ID
//echo $fbid;
          // $profile= $graphObject->getProperty('picture');
           //echo $profile;

    /* ---- Session Variables -----*/
        $_SESSION['FBID'] = $fbid;
        $_SESSION['FULLNAME'] = $fbfullname;
        $_SESSION['EMAIL'] =  $femail;

         // $accessToken = $session->getAccessToken();

/*
if(!file_exists($imagePath))
 {
 file_put_contents($imagePath,$img);
 $img = file_get_contents('https://graph.facebook.com/'.$_SESSION['FBID'].'/picture?type=large');
$imagePath = 'profilepic/'.$_SESSION['FBID'].'.png';
}
*/

header("location: index.php");
      exit();
}




 // Close connection







else {
  $loginUrl = $helper->getLoginUrl();
 header("Location: ".$loginUrl);

}
?>
