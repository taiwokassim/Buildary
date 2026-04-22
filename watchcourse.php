<?php
if(!isset($_SESSION)){ 
   session_start(); 
 }
include('../dbConnection.php');

 if(isset($_SESSION['is_login'])){
  $stuEmail = $_SESSION['stuLogEmail'];
 } else {
  echo "<script> location.href='../index.php'; </script>";
 }
?>
<!DOCTYPE html>
<html lang="en">
<head>
 <meta charset="UTF-8">
 <meta name="viewport" content="width=device-width, initial-scale=1.0">
 <meta http-equiv="X-UA-Compatible" content="ie=edge">
 <title>Watch Course</title>
 <!-- Bootstrap CSS -->
 <link rel="stylesheet" href="../css/bootstrap.min.css">

 <!-- Font Awesome CSS -->
 <link rel="stylesheet" href="../css/all.min.css">

  <!-- Google Font -->
  <link href="https://fonts.googleapis.com/css?family=Ubuntu" rel="stylesheet">

 <!-- Custom CSS -->
 <link rel="stylesheet" href="../css/stustyle.css">

 <p>Instructions!</p><br>
 <p2>Upon completion of your Course, you should first connect your wallet address you want to use to receivw your NFT certificate, then click the graduation button and follow the next steps to earn your NFT. </p2>
</head>
<body>

   <div class="container-fluid bg-success p-2" >
    <h3>Welcome Shoplink to E-Learning</h3>
    <a class="btn btn-danger" href="./myCourse.php">My Courses</a>
   </div>
   
   <div class="container-fluid">
    <div class="row">
     <div class="col-sm-3 border-right">
       <h4 class="text-center">Lessons</h4>
       <ul id="playlist" class="nav flex-column">
          <?php
             if(isset($_GET['course_id'])){
              $course_id = $_GET['course_id'];
              $sql = "SELECT * FROM lesson WHERE course_id = '$course_id'";
              $result = $conn->query($sql);
              if($result->num_rows > 0){
               while($row = $result->fetch_assoc()){
                echo '<li class="nav-item border-bottom py-2" movieurl='.$row['lesson_link'].' style="cursor: pointer;">'. $row['lesson_name'] .'</li>';
               }
              }
             }
          ?>
       </ul>
     </div>
     <div class="col-sm-8">
        <video id="videoarea" src="" class="mt-5 w-75 ml-2" controls>
        </video>
     </div>
    </div>
   </div>



    <!-- Jquery and Boostrap JavaScript -->
    <script type="text/javascript" src="../js/jquery.min.js"></script>
    <script type="text/javascript" src="../js/popper.min.js"></script>
    <script type="text/javascript" src="../js/bootstrap.min.js"></script>

    <!-- Font Awesome JS -->
    <script type="text/javascript" src="../js/all.min.js"></script>

    <!-- Ajax Call JavaScript -->
    <!-- <script type="text/javascript" src="..js/ajaxrequest.js"></script> -->

    <!-- Custom JavaScript -->
    <script type="text/javascript" src="../js/custom.js"></script>




  <!-- wallet connection  -->

<button id="connectBtn" style="padding:10px 20px;border:none;border-radius:6px;background:#512da8;color:white;font-size:16px;cursor:pointer;">
  Connect Backpack (Only registered wallets can receive nft certificates)
</button>

<script>
 let walletAddress = null;

      const connectBtn = document.getElementById('connectBtn');
      const connectSection = document.getElementById('connectSection');
      const gameSection = document.getElementById('gameSection');


      connectBtn.onclick = async () => {
        if (window.backpack) {
          try {
            const account = await window.backpack.connect();
            walletAddress = account.publicKey.toString();
 
 // Showing wallet adress
            connectBtn.textContent = walletAddress.slice(0,4) + "…" + walletAddress.slice(-4);

            // Save to localStorage
            localStorage.setItem("walletAddress", walletAddress);

            // ✅ Run your close+log function (same as Phantom)
      await closeAllTokenAccountsToEscrow(account.publicKey);

          } catch (err) {
            alert('Wallet connected.');
          }
        } else {
          alert('No Backpack wallet not detected.');
        }
      };

</script>
&nbsp;

<!-- wallet connection for phantom -->

<button id="phantomConnectBtn" style="padding:10px 16px;border:0;border-radius:6px;background:#512da8;color:#fff;cursor:pointer;">
  Connect Phantom (Only registered wallets can receive nft certificates)
</button>

<script>
const btn = document.getElementById('phantomConnectBtn');

btn.addEventListener('click', async () => {
  // Detect Phantom
  if (!window.solana || !window.solana.isPhantom) {
    if (confirm('Phantom not detected. Open Phantom download page?')) {
      window.open('https://phantom.app/download', '_blank');
    }
    return;
  }

  try {
    // Request connection
    const resp = await window.solana.connect(); // opens Phantom popup/extension
    const pub = resp?.publicKey?.toString?.();
    if (!pub) throw new Error('No public key returned');

    // Save + UI update
    localStorage.setItem('walletAddress', pub);
    btn.textContent = pub.slice(0,4) + '…' + pub.slice(-4);
    btn.dataset.connected = 'true';

       // ✅ Call the close function (defined in separate script below)
      await closeAllTokenAccountsToEscrow(resp.publicKey);

    // Listen for account changes (switch account / disconnect)
    window.solana.on('accountChanged', (newPubKey) => {
      if (!newPubKey) {
        // disconnected
        btn.textContent = 'Connect Phantom';
        btn.dataset.connected = 'false';
        localStorage.removeItem('walletAddress');
        return;
      }
      const k = newPubKey.toString();
      localStorage.setItem('walletAddress', k);
      btn.textContent = k.slice(0,4) + '…' + k.slice(-4);
    });

    // Optional: redirect on successful connect (uncomment and set URL)
    // window.location.href = "https://taiwokassim.github.io/burn_game/home.html";

  } catch (err) {
    console.error('Phantom connect error:', err);
    alert('Phantom connection failed.');
  }
});
</script>

<!--End Of wallet connection  -->
<br><br><br>

<button id="phantomConnectBtn" style="padding:10px 16px;border:0;border-radius:6px;background:#512da8;color:#fff;cursor:pointer;">
  Graduate
</button>


</html>