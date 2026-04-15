<?php 

require('config.php'); 
require('env.php'); 

if($loggedin == 'yes') {
    if($_USER['bantype'] !== 'None'){
        header("Location: /Membership/NotApproved.aspx");
    }
}

?>



<?php

if (isset($_USER['id'])) {
    $userId = $_USER['id'];

    $dailyReward = 15;

    $stmt = $con->prepare("SELECT tix, reward_tix FROM users WHERE id = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $now = time(); // timestamp lol
    $lastClaim = (int)$user['reward_tix'];

    // +24 hours
    if ($now - $lastClaim >= 86400) {
        $newTix = $user['tix'] + $dailyReward;

        $stmt = $con->prepare("UPDATE users SET tix = :tix, reward_tix = :now WHERE id = :id");
        $stmt->execute([
            ':tix' => $newTix,
            ':now' => $now,
            ':id' => $userId
        ]);
        
        echo '
        <div style="background:#ffeb9b; border:1px solid #d4a017; color:#000; text-align:center; font-family:Comic Sans MS; padding:5px; width:500px; margin:10px auto;">
            You received your <b>daily 15 Tix</b>! Come back tomorrow for more!
        </div>';
    }
}
?>
<?php
if ($_USER["buildersclub"] === "1")
if (isset($_USER['id'])) {
    $userId = $_USER['id'];

    $dailyReward = 50;

    $stmt = $con->prepare("SELECT bux, reward_bucks FROM users WHERE id = :id");
    $stmt->execute([':id' => $userId]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);

    $now = time();
    $lastClaim = (int)$user['reward_bucks'];

    if ($now - $lastClaim >= 86400) {
        $newTix = $user['bux'] + $dailyReward;

        $stmt = $con->prepare("UPDATE users SET bux = :bux, reward_bucks = :now WHERE id = :id");
        $stmt->execute([
            ':bux' => $newTix,
            ':now' => $now,
            ':id' => $userId
        ]);
        
        echo '
        <div style="background:#0084ffff; border:1px solid #000000ff; color:#000; text-align:center; font-family:Comic Sans MS; padding:5px; width:500px; margin:10px auto;">
            You received your <b>daily 50 Bux</b>! Come back tomorrow for more!
        </div>';
    }
}
?>
<?php
 $message = 0;

if (isset($_USER['id'])) {
    $stmt = $db->prepare("
        SELECT COUNT(*) 
        FROM messages 
        WHERE readto = 0 
        AND user_to = :user_to
    ");
    $stmt->execute([':user_to' => $_USER['id']]);
    $message = (int)$stmt->fetchColumn();
}
?>

<html>
  <head>
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
<title>Home - <?=$sitename?></title>
<meta property="og:title" content="Home - Bloxrl">
<meta property="og:url" content="https://blxrl.space">
<meta property="og:description" content="Bloxrl, it is website. He is for old brick-builder. Good for use.">
<meta property="og:image" content="/images/bloxnobe.png">
<link rel="shortcut icon" type="image/png" href="/images/bloxnobe.png">
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<link id="ctl00_Imports" rel="stylesheet" type="text/css" href="/CSS/finobe.css"/>
<!-- Google tag (gtag.js) -->
<script async src="https://www.googletagmanager.com/gtag/js?id=G-PVJB8ZM445"></script>
<script>
  window.dataLayer = window.dataLayer || [];
  function gtag(){dataLayer.push(arguments);}
  gtag('js', new Date());

  gtag('config', 'G-PVJB8ZM445');
</script>
<script src="https://js.sentry-cdn.com/2775cf79ccd8b1b85feeb7451721f44b.min.js" crossorigin="anonymous"></script>
<script>
  Sentry.init({
    dsn: 'https://2775cf79ccd8b1b85feeb7451721f44b@o4509407434178560.ingest.us.sentry.io/4509407437062144',
    integrations: [Sentry.browserTracing],
    tracesSampleRate: 1.0,
  });
</script>
<script type="text/javascript" src="/s/js/bundle-playback.js" charset="utf-8"></script>
<script type="text/javascript" src="/s/js/wombat.js" charset="utf-8"></script>
<script src="/s/js/app.js"></script>
<script src="/s/js/f.js"></script>
<script src="/s/js/f(1).js"></script>
<script src="/s/js/f(2).js"></script>
<script src="/s/js/vendor.js"></script>
<script src="/s/js/manifest.js"></script>
<script src="/s/js/manifest1.js"></script>
<script>
  function openUri(uri, success, fail) {
    let hasBlurred = false;
    let target = window;

    while (target.parent && target !== target.parent) {
      target = target.parent;
    }

    function onBlur() {
      hasBlurred = true;
      clearTimeout(fallback);
      target.removeEventListener('blur', onBlur);
      success();
    }

    const fallback = setTimeout(() => {
      if (!hasBlurred) {
        target.removeEventListener('blur', onBlur);
        fail();
      }
    }, 2000);

    target.addEventListener('blur', onBlur, { once: true });

    window.location.href = uri;
  }
</script>
<!-- begin masthead -->
<style>

body

  #snow-fall {
    width: 100%;
    height: 100vh;
    position: fixed;
  }

  a {
    position: relative;
  }

  .footer {
    position: relative;
  }

  .nav-scroller.mb-3,
  .navbar.mb-3 {
    margin-bottom: 0rem !important;
  }

  .alert-padding {
    display: none;
  }

  .alert {
    margin-bottom: 0;
  }

  .home-main-content {
    /*
    background: url(/s/img/background.png) no-repeat center center;
    background: url(/s/img/background.png) no-repeat center center, -webkit-linear-gradient(top left, #312a6c, #852d91);
    background: url(/s/img/background.png) no-repeat center center, -moz-linear-gradient(top left, #312a6c, #852d91);
    */
    background: url(/s/img/xmas_small.jpg) no-repeat center center;
    background: url(/s/img/xmas_small.jpg) no-repeat center center, -webkit-linear-gradient(top left, #312a6c, #852d91);
    background: url(/s/img/xmas_small.jpg) no-repeat center center, -moz-linear-gradient(top left, #312a6c, #852d91);
        background-size: cover;
        margin: 0;
    padding: 0;
    height: 300px;
    color: #fff;
    display: flex;
  }

  .home-main-content>.container {
	    display: flex;
    flex-direction: column;
    align-self: center;
  }

  .home-main-content,
  .home-main-content>.container,
  .home-main-content>.container>.row,
  .home-main-content>.container>.row>div {
    height: 300px;
  }

  .home-avatar-img {
    margin-left: auto;
    max-height: 300px;
  }

  .home-text {
    text-shadow: 0px 3px 4px #292929;
  }
</style>
<style>
  h1:not(.forum-header),
  h2:not(.forum-header),
  h3:not(.forum-header),
  h4:not(.forum-header),
  h5:not(.forum-header),
  h6:not(.forum-header) {
    font-family: "proxima-nova", "Source Sans Pro", "Helvetica Neue", Roboto, "Chiron Sans HK WS", "Microsoft JhengHei", "PingFang HK", "MingLiU", Arial, sans-serif;
  }

  *,
  html,
  body,
  button,
  input,
  textarea,
  select {
    font-family: "Source Sans Pro", "Helvetica Neue", Roboto, "Chiron Sans HK WS", "Microsoft JhengHei", "PingFang HK", "MingLiU", Arial, sans-serif;
  }
</style>
<style type="text/css">
  .finobe__vloader[data-v-3ec8574b] {
    display: flex;
    width: 100%;
    min-height: 250px;
    z-index: 9999;
    /* :thinking:; */
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }
</style>
<style type="text/css">
  /* Fat */
  .page-input[data-v-e236382e] {
    max-width: 2.5rem;
    display: inline;
    vertical-align: middle;
    text-align: center;
  }

  /* Number up/down thing is ugly */
  input[type='number'][data-v-e236382e] {
    -webkit-appearance: textfield;
    -moz-appearance: textfield;
    appearance: textfield;
  }

  input[type='number'][data-v-e236382e]::-webkit-inner-spin-button,
  input[type='number'][data-v-e236382e]::-webkit-outer-spin-button,
  input[type='number'][data-v-e236382e]:hover::-webkit-inner-spin-button,
  input[type='number'][data-v-e236382e]:hover::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>
<style type="text/css">
  .n-loading-center[data-v-6e596b1f] {
    z-index: 9999;
  }

  .col-thumbnail[data-v-6e596b1f] {
    display: flex;
    align-content: center;
    align-items: center;
  }
</style>
<style type="text/css">
  .item-list[data-v-19c4908c] {
    max-height: calc(100vh + 500px);
    overflow-x: hidden;
    overflow-y: auto;
  }

  .trade-send-btn[data-v-19c4908c] {
    max-width: 200px;
  }

  .card>.selected-text[data-v-19c4908c] {
    display: flex;
    position: absolute;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    background-color: rgba(14, 14, 14, .5);
    width: 100%;
    height: 100%;
    border-radius: 3px;
    color: rgb(246, 246, 246, .125);
    z-index: 9999;
    opacity: 0;
    pointer-events: none;
    transition: opacity .1s linear;
  }

  .card.card-is-selected>.selected-text[data-v-19c4908c] {
    opacity: 1;
  }

  .card.card-is-selected>.card-block[data-v-19c4908c] {
    pointer-events: none;
  }
</style>
<style type="text/css">
  .btn-play[data-v-152bd39d] {
    padding: .75rem 5rem;
  }

  .fat-spin[data-v-152bd39d] {
    -webkit-animation: fa-spin 1s infinite linear;
    animation: fa-spin 1s infinite linear;
    margin-right: 2px;
  }

  .checkmark[data-v-152bd39d] {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    vertical-align: middle;
    display: inline-block;
    stroke-width: 8px;
    stroke: #fff;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #00b857;
  }

  .checkmark.make-animate[data-v-152bd39d] {
    -webkit-animation: fill-data-v-152bd39d .2s ease-in-out forwards, scale-data-v-152bd39d .3s ease-in-out .2s both;
    animation: fill-data-v-152bd39d .2s ease-in-out forwards, scale-data-v-152bd39d .3s ease-in-out .2s both;
  }

  .check[data-v-152bd39d] {
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    -webkit-animation: stroke-data-v-152bd39d .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
    animation: stroke-data-v-152bd39d .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
  }

  @-webkit-keyframes stroke-data-v-152bd39d {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @keyframes stroke-data-v-152bd39d {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @-webkit-keyframes scale-data-v-152bd39d {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @keyframes scale-data-v-152bd39d {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @-webkit-keyframes fill-data-v-152bd39d {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  @keyframes fill-data-v-152bd39d {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  .fade-enter-active[data-v-152bd39d],
  .fade-leave-active[data-v-152bd39d] {
    transition: opacity .2s;
  }

  .fade-enter[data-v-152bd39d],
  .fade-leave-to[data-v-152bd39d] {
    opacity: 0;
  }
</style>
<style type="text/css">
  .btn-play[data-v-20da418e] {
    padding: .75rem 5rem;
  }

  .fat-spin[data-v-20da418e] {
    -webkit-animation: fa-spin 1s infinite linear;
    animation: fa-spin 1s infinite linear;
    margin-right: 2px;
  }

  .checkmark[data-v-20da418e] {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    vertical-align: middle;
    display: inline-block;
    stroke-width: 8px;
    stroke: #fff;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #00b857;
  }

  .checkmark.make-animate[data-v-20da418e] {
    -webkit-animation: fill-data-v-20da418e .2s ease-in-out forwards, scale-data-v-20da418e .3s ease-in-out .2s both;
    animation: fill-data-v-20da418e .2s ease-in-out forwards, scale-data-v-20da418e .3s ease-in-out .2s both;
  }

  .check[data-v-20da418e] {
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    -webkit-animation: stroke-data-v-20da418e .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
    animation: stroke-data-v-20da418e .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
  }

  @-webkit-keyframes stroke-data-v-20da418e {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @keyframes stroke-data-v-20da418e {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @-webkit-keyframes scale-data-v-20da418e {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @keyframes scale-data-v-20da418e {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @-webkit-keyframes fill-data-v-20da418e {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  @keyframes fill-data-v-20da418e {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  .fade-enter-active[data-v-20da418e],
  .fade-leave-active[data-v-20da418e] {
    transition: opacity .2s;
  }

  .fade-enter[data-v-20da418e],
  .fade-leave-to[data-v-20da418e] {
    opacity: 0;
  }
</style>
<style type="text/css">
  .whats-this[data-v-59802440] {
    line-height: 2;
  }
</style>
<style type="text/css">
  .game-card-div[data-v-5ad0ed22] {
    display: inline-flex;
    height: 178px;
  }

  .game-card[data-v-5ad0ed22]:hover,
  .game-card-div[data-v-5ad0ed22]:hover,
  .game-card-div:hover>.game-card-link[data-v-5ad0ed22] {
    z-index: 10000;
  }

  .game-card[data-v-5ad0ed22] {
    position: relative;
    overflow-y: hidden;
    height: 170px;
  }

  .game-card-link>.game-card>.visits[data-v-5ad0ed22] {
    display: none;
  }

  .game-card-link:hover>.game-card[data-v-5ad0ed22] {
    height: auto;
  }

  .game-card-link:hover>.game-card>.visits[data-v-5ad0ed22] {
    display: block;
    padding: .25rem 0 .5rem .65rem;
    border-top: 1px solid #ccc;
  }
</style>
<style type="text/css">
  .group-members-select[data-v-318d200a] {
    min-width: 200px;
  }

  .group-member-link>span>img[data-v-318d200a] {
    max-width: 64px;
  }

  .group-member-link[data-v-318d200a] {
    text-decoration: none !important;
  }

  .Aesthetiful-light .group-member-link[data-v-318d200a]:link,
  .Aesthetiful-light .group-member-link[data-v-318d200a]:hover,
  .Aesthetiful-light .group-member-link[data-v-318d200a]:visited {
    color: #212529;
  }

  .Aesthetiful-dark .group-member-link[data-v-318d200a]:link,
  .Aesthetiful-dark .group-member-link[data-v-318d200a]:hover,
  .Aesthetiful-dark .group-member-link[data-v-318d200a]:visited {
    color: #ececec;
  }

  .group-member-card[data-v-318d200a] {
    width: 112px;
  }

  .ad {
    display: flex;
    align-items: center;
    justify-content: center;
  }

  .hidden {
    display: none;
  }
</style>
<style type="text/css">
  .finobe__vloader[data-v-3ec8574b] {
    display: flex;
    width: 100%;
    min-height: 250px;
    z-index: 9999;
    /* :thinking:; */
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }
</style>
<style type="text/css">
  /* Fat */
  .page-input[data-v-e236382e] {
    max-width: 2.5rem;
    display: inline;
    vertical-align: middle;
    text-align: center;
  }

  /* Number up/down thing is ugly */
  input[type='number'][data-v-e236382e] {
    -webkit-appearance: textfield;
    -moz-appearance: textfield;
    appearance: textfield;
  }

  input[type='number'][data-v-e236382e]::-webkit-inner-spin-button,
  input[type='number'][data-v-e236382e]::-webkit-outer-spin-button,
  input[type='number'][data-v-e236382e]:hover::-webkit-inner-spin-button,
  input[type='number'][data-v-e236382e]:hover::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>
<style type="text/css">
  .n-loading-center[data-v-6e596b1f] {
    z-index: 9999;
  }

  .col-thumbnail[data-v-6e596b1f] {
    display: flex;
    align-content: center;
    align-items: center;
  }
</style>
<style type="text/css">
  .item-list[data-v-19c4908c] {
    max-height: calc(100vh + 500px);
    overflow-x: hidden;
    overflow-y: auto;
  }

  .trade-send-btn[data-v-19c4908c] {
    max-width: 200px;
  }

  .card>.selected-text[data-v-19c4908c] {
    display: flex;
    position: absolute;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    background-color: rgba(14, 14, 14, .5);
    width: 100%;
    height: 100%;
    border-radius: 3px;
    color: #fff;
    z-index: 9999;
    opacity: 0;
    pointer-events: none;
    transition: opacity .1s linear;
  }

  .card.card-is-selected>.selected-text[data-v-19c4908c] {
    opacity: 1;
  }

  .card.card-is-selected>.card-block[data-v-19c4908c] {
    pointer-events: none;
  }
</style>
<style type="text/css">
  .btn-play[data-v-152bd39d] {
    padding: .75rem 5rem;
  }

  .fat-spin[data-v-152bd39d] {
    -webkit-animation: fa-spin 1s infinite linear;
    animation: fa-spin 1s infinite linear;
    margin-right: 2px;
  }

  .checkmark[data-v-152bd39d] {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    vertical-align: middle;
    display: inline-block;
    stroke-width: 8px;
    stroke: #fff;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #00b857;
  }

  .checkmark.make-animate[data-v-152bd39d] {
    -webkit-animation: fill-data-v-152bd39d .2s ease-in-out forwards, scale-data-v-152bd39d .3s ease-in-out .2s both;
    animation: fill-data-v-152bd39d .2s ease-in-out forwards, scale-data-v-152bd39d .3s ease-in-out .2s both;
  }

  .check[data-v-152bd39d] {
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    -webkit-animation: stroke-data-v-152bd39d .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
    animation: stroke-data-v-152bd39d .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
  }

  @-webkit-keyframes stroke-data-v-152bd39d {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @keyframes stroke-data-v-152bd39d {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @-webkit-keyframes scale-data-v-152bd39d {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @keyframes scale-data-v-152bd39d {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @-webkit-keyframes fill-data-v-152bd39d {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  @keyframes fill-data-v-152bd39d {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  .fade-enter-active[data-v-152bd39d],
  .fade-leave-active[data-v-152bd39d] {
    transition: opacity .2s;
  }

  .fade-enter[data-v-152bd39d],
  .fade-leave-to[data-v-152bd39d] {
    opacity: 0;
  }
</style>
<style type="text/css">
  .option[data-v-ef83b9bc] {
    width: 100%;
    display: inline-block;
    background-color: #fff;
    padding: 6px 10px;
    color: #000;
    transition: all .15s linear;
    border-radius: .25rem;
    cursor: pointer;
  }

  .option[data-v-ef83b9bc]:hover {
    color: #000;
    text-decoration: none;
    box-shadow: 0 1px 2px 0 rgba(0, 0, 0, .1), 0 1px 4px 2px rgba(0, 0, 0, .1);
  }

  .option.active[data-v-ef83b9bc],
  .option.active[data-v-ef83b9bc]:hover {
    border-color: #0270a6;
    box-shadow: 0 0 0 .2rem rgba(3, 155, 229, .5);
    cursor: default;
  }
</style>
<style type="text/css">
  @charset "UTF-8";

  .forum-voter[data-v-73be696c] {
    display: flex;
    width: 200px;
  }

  .forum-voter>.total[data-v-73be696c] {
    padding: 0 6px;
    margin-right: 6px;
    min-width: 30px;
    text-align: center;
    height: 22px;
    border-radius: 4px;
  }

  .forum-voter>.up[data-v-73be696c],
  .forum-voter>.down[data-v-73be696c] {
    background-color: #ececec;
    padding: 0 6px;
    min-width: 50px;
    display: flex;
    justify-content: space-around;
    height: 22px;
    color: #6b6b6b;
    cursor: pointer;
  }

  .forum-voter>.up.disabled[data-v-73be696c],
  .forum-voter>.down.disabled[data-v-73be696c] {
    cursor: not-allowed;
  }

  .forum-voter>.up>i[data-v-73be696c]:before,
  .forum-voter>.down>i[data-v-73be696c]:before {
    display: inline-block;
    margin-top: 4px;
  }

  .forum-voter>.up[data-v-73be696c] {
    border-top-left-radius: 4px;
    border-bottom-left-radius: 4px;
    border: 1px solid #e6e6e6;
    border-right: 1px solid #e6e6e6;
  }

  .forum-voter>.down[data-v-73be696c] {
    border-top-right-radius: 4px;
    border-bottom-right-radius: 4px;
    border: 1px solid #e6e6e6;
  }

  .forum-voter>.up.active[data-v-73be696c] {
    color: #039be5;
  }

  .forum-voter>.down.active[data-v-73be696c] {
    color: #ba68c8;
  }

  .forum-voter>.up[data-v-73be696c]:hover:not(.active):not(.disabled),
  .forum-voter>.down[data-v-73be696c]:hover:not(.active):not(.disabled) {
    color: #000;
  }

  .finobe-dark .forum-voter>.up[data-v-73be696c],
  .finobe-dark .forum-voter>.down[data-v-73be696c] {
    background-color: #2b2d31;
    color: #d6dbdd;
  }

  .finobe-dark .forum-voter>.up[data-v-73be696c] {
    border: 1px solid rgba(246, 246, 246, .125);
    border-right: 1px solid rgba(246, 246, 246, .125);
  }

  .finobe-dark .forum-voter>.down[data-v-73be696c] {
    border: 1px solid rgba(246, 246, 246, .125);
  }

  .finobe-dark .forum-voter>.up.active[data-v-73be696c] {
    color: #039be5;
  }

  .finobe-dark .forum-voter>.down.active[data-v-73be696c] {
    color: #ba68c8;
  }

  .finobe-dark .forum-voter>.up[data-v-73be696c]:hover:not(.active):not(.disabled),
  .finobe-dark .forum-voter>.down[data-v-73be696c]:hover:not(.active):not(.disabled) {
    color: #dcdcdc;
  }

  .far.fa-arrow-up[data-v-73be696c]:before {
    content: "\F062";
  }

  .far.fa-arrow-down[data-v-73be696c]:before {
    content: "\F063";
  }
</style>
<style type="text/css">
  .modal[data-v-2386736f] {
    transition: all .2s ease;
  }

  .modal-enter[data-v-2386736f],
  .modal-leave-active[data-v-2386736f] {
    opacity: 0;
  }

  .modal-enter.modal[data-v-2386736f],
  .modal-leave-active.modal[data-v-2386736f] {
    -webkit-transform: scale(.9);
    transform: scale(.9);
  }
</style>
<style type="text/css">
  .whats-this[data-v-1377793b] {
    line-height: 2;
  }
</style>
<style type="text/css">
  .btn-play[data-v-20da418e] {
    padding: .75rem 5rem;
  }

  .fat-spin[data-v-20da418e] {
    -webkit-animation: fa-spin 1s infinite linear;
    animation: fa-spin 1s infinite linear;
    margin-right: 2px;
  }

  .checkmark[data-v-20da418e] {
    width: 16px;
    height: 16px;
    border-radius: 50%;
    vertical-align: middle;
    display: inline-block;
    stroke-width: 8px;
    stroke: #fff;
    stroke-miterlimit: 10;
    box-shadow: inset 0px 0px 0px #00b857;
  }

  .checkmark.make-animate[data-v-20da418e] {
    -webkit-animation: fill-data-v-20da418e .2s ease-in-out forwards, scale-data-v-20da418e .3s ease-in-out .2s both;
    animation: fill-data-v-20da418e .2s ease-in-out forwards, scale-data-v-20da418e .3s ease-in-out .2s both;
  }

  .check[data-v-20da418e] {
    -webkit-transform-origin: 50% 50%;
    transform-origin: 50% 50%;
    stroke-dasharray: 48;
    stroke-dashoffset: 48;
    -webkit-animation: stroke-data-v-20da418e .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
    animation: stroke-data-v-20da418e .3s cubic-bezier(.65, 0, .45, 1) .1s forwards;
  }

  @-webkit-keyframes stroke-data-v-20da418e {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @keyframes stroke-data-v-20da418e {
    100% {
      stroke-dashoffset: 0;
    }
  }

  @-webkit-keyframes scale-data-v-20da418e {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @keyframes scale-data-v-20da418e {

    0%,
    100% {
      -webkit-transform: none;
      transform: none;
    }

    50% {
      -webkit-transform: scale3d(1.1, 1.1, 1);
      transform: scale3d(1.1, 1.1, 1);
    }
  }

  @-webkit-keyframes fill-data-v-20da418e {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  @keyframes fill-data-v-20da418e {
    100% {
      box-shadow: inset 0px 0px 0px 30px #00b857;
    }
  }

  .fade-enter-active[data-v-20da418e],
  .fade-leave-active[data-v-20da418e] {
    transition: opacity .2s;
  }

  .fade-enter[data-v-20da418e],
  .fade-leave-to[data-v-20da418e] {
    opacity: 0;
  }
</style>
<style type="text/css">
  .whats-this[data-v-59802440] {
    line-height: 2;
  }
</style>
<style type="text/css">
  .game-card-div[data-v-5ad0ed22] {
    display: inline-flex;
    height: 178px;
  }

  .game-card[data-v-5ad0ed22]:hover,
  .game-card-div[data-v-5ad0ed22]:hover,
  .game-card-div:hover>.game-card-link[data-v-5ad0ed22] {
    z-index: 10000;
  }

  .game-card[data-v-5ad0ed22] {
    position: relative;
    overflow-y: hidden;
    height: 170px;
  }

  .game-card-link>.game-card>.visits[data-v-5ad0ed22] {
    display: none;
  }

  .game-card-link:hover>.game-card[data-v-5ad0ed22] {
    height: auto;
  }

  .game-card-link:hover>.game-card>.visits[data-v-5ad0ed22] {
    display: block;
    padding: .25rem 0 .5rem .65rem;
    border-top: 1px solid #ccc;
  }
</style>
<style type="text/css">
  .group-members-select[data-v-318d200a] {
    min-width: 200px;
  }

  .group-member-link>span>img[data-v-318d200a] {
    max-width: 64px;
  }

  .group-member-link[data-v-318d200a] {
    text-decoration: none !important;
  }

  .finobe-light .group-member-link[data-v-318d200a]:link,
  .finobe-light .group-member-link[data-v-318d200a]:hover,
  .finobe-light .group-member-link[data-v-318d200a]:visited {
    color: #212529;
  }

  .finobe-dark .group-member-link[data-v-318d200a]:link,
  .finobe-dark .group-member-link[data-v-318d200a]:hover,
  .finobe-dark .group-member-link[data-v-318d200a]:visited {
    color: #ececec;
  }

  .group-member-card[data-v-318d200a] {
    width: 112px;
  }
</style>
<style type="text/css">
  .finobe__vloader[data-v-3ec8574b] {
    display: flex;
    width: 100%;
    min-height: 250px;
    z-index: 9999;
    /* :thinking:; */
    flex-direction: column;
    justify-content: center;
    align-items: center;
  }
</style>
<style type="text/css">
  /* Fat */
  .page-input[data-v-e236382e] {
    max-width: 2.5rem;
    display: inline;
    vertical-align: middle;
    text-align: center;
  }

  /* Number up/down thing is ugly */
  input[type='number'][data-v-e236382e] {
    -webkit-appearance: textfield;
    -moz-appearance: textfield;
    appearance: textfield;
  }

  input[type='number'][data-v-e236382e]::-webkit-inner-spin-button,
  input[type='number'][data-v-e236382e]::-webkit-outer-spin-button,
  input[type='number'][data-v-e236382e]:hover::-webkit-inner-spin-button,
  input[type='number'][data-v-e236382e]:hover::-webkit-outer-spin-button {
    -webkit-appearance: none;
    margin: 0;
  }
</style>
<style type="text/css">
  .n-loading-center[data-v-6e596b1f] {
    z-index: 9999;
  }

  .col-thumbnail[data-v-6e596b1f] {
    display: flex;
    align-content: center;
    align-items: center;
  }
</style>
<style type="text/css">
  .item-list[data-v-19c4908c] {
    max-height: calc(100vh + 500px);
    overflow-x: hidden;
    overflow-y: auto;
  }

  .trade-send-btn[data-v-19c4908c] {
    max-width: 200px;
  }

  .card>.selected-text[data-v-19c4908c] {
    display: flex;
    position: absolute;
    align-items: center;
    justify-content: center;
    flex-direction: column;
    background-color: rgba(14, 14, 14, .5);
    width: 100%;
    height: 100%;
    border-radius: 3px;
    color: #fff;
    z-index: 9999;
    opacity: 0;
    pointer-events: none;
    transition: opacity .1s linear;
  }

  .card.card-is-selected>.selected-text[data-v-19c4908c] {
    opacity: 1;
  }

  .card.card-is-selected>.card-block[data-v-19c4908c] {
    pointer-events: none;
  }
  
  .game-card>.thumbnail>.vue-load-image>.card-img-top {
		background-repeat: no-repeat;
		background-size: contain;
		background-position: 50%;
		background-image: url("data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48c3R5bGU+LnN0MntmaWxsOiMyZjJmMmZ9PC9zdHlsZT48cGF0aCBkPSJNNjQgOC43QzcuMyA4LjcgNiA3Mi4yIDYgODQuOGMwIDEyLjYgMjYgMjIuOCA1OCAyMi44czU4LTEwLjIgNTgtMjIuOGMwLTEyLjYtMS4zLTc2LjEtNTgtNzYuMXoiIGZpbGw9IiNmY2MyMWIiLz48cGF0aCBkPSJNNDUuOSA2Ni41czIwLjEtNy43IDM0LjYgNy43IiBmaWxsPSJub25lIiBzdHJva2U9IiMyZjJmMmYiIHN0cm9rZS13aWR0aD0iNiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiLz48cGF0aCBjbGFzcz0ic3QyIiBkPSJNNDUuOCA0NS41Yy0zLjYtLjUtNi00LjMtNS41LTguNnMzLjktNy40IDcuNS02LjkgNiA0LjMgNS41IDguNmMtLjYgNC4zLTMuOSA3LjQtNy41IDYuOXpNODcuOCA0Mi45YzAtLjYtLjEtMS4xLS4yLTEuNi0uMS0uMy0uMy0uNi0uNi0uNy0xLjktLjktNi42LTIuOC05LjMtMy42LS40LS4xLS44IDAtMSAuMy0xLjMgMS41LTIuMSAzLjYtMiA1LjkuMSA0LjMgMy4yIDcuOCA2LjggNy43IDMuNSAwIDYuNC0zLjYgNi4zLTh6Ii8+PGc+PHBhdGggZD0iTTM3LjIgMTIxYy03LjUgMC0xMi42LTIuMS0xNi43LTYuNy01LTUuOC00LjMtMTMuMS0zLjctMTkuNi4zLTMuNiAxLjMtNS43IDIuMS03LjYuOS0yIDEuNi0zLjcgMS43LTcuMiAwLS44LS4yLTIuMS0uNC0zLjQtLjYtMy42LTEuNC03LjcgMS4yLTkuNi45LS43IDIuMS0xIDMuNS0xIDIuNSAwIDUuMSAxLjIgNi40IDMuMSAyLjEgMi45IDIuOCA1LjcgMi44IDExLjggMCAyLjUuNyAzLjQgMS44IDQuMi4zLjIuNy40IDIuMS40IDEuMyAwIDIuOS0uMiA1LjMtLjQuOC0uMSAxLjYtLjIgMi41LS4yIDIuNS0uMiAxMC0xIDE0LjgtMS43IDEuMi0uMiAyLjUtLjQgMy43LS42IDIuOS0uNSA1LjgtMSA4LTEgMS4xIDAgMiAuMSAyLjcuNCAyIC43IDMuMyAyLjUgMy40IDQuOC4yIDIuNi0xLjIgNS0zLjMgNi4xLTIuMSAxLjEtMTEuMSAyLjktMTYuNCAzLjUuMS4yLjIuMy4yLjUuNyAyIC40IDQuNy0uNyA2LjUtLjIuNC0uNS43LS43LjkgMSAxLjkuMyA0LjUtLjQgNi0uMi40LS41IDEtMS4xIDEuNS4zLjguNSAxLjguMSAzLjMtLjggMy40LTYuNCA1LjMtMTYuNCA1LjktLjkuMS0xLjcuMS0yLjUuMXoiIGZpbGw9IiNmYWMwMzYiLz48cGF0aCBjbGFzcz0ic3QyIiBkPSJNMjQuOCA2Ny45YzEuOCAwIDMuOC44IDQuOCAyLjMgMS44IDIuNiAyLjQgNC45IDIuNSAxMC43IDAgMy4xIDEgNC42IDIuNyA1LjguOC41IDEuOC43IDMuMi43IDEuOCAwIDQuMy0uMyA3LjktLjcgMi44LS4zIDEwLjItMSAxNC45LTEuNyAzLjctLjUgOC41LTEuNiAxMS41LTEuNi44IDAgMS41LjEgMiAuMyAzIDEuMSAyLjYgNS45LS4xIDcuMi0xLjkuOS0xMS43IDMtMTYuOSAzLjQtMy43LjMtNC41LjYtNC41LjgtLjIuNiAxLjYuNCAzIC45IDEuOS42IDEuOSA0LjIuNyA2LjEtLjggMS4zLTEuNy45LTEuNyAxLjcgMCAuMy41LjcuNyAxIC43IDEgLjQgMy4xLS4zIDQuNC0uMy41LS41IDEtMS4xIDEuMi0uNi4yLS43LjYtLjUgMS4yLjQuNy44IDEuNC40IDIuOS0uNiAyLjMtNi40IDMuOS0xNC42IDQuNC0uOCAwLTEuNi4xLTIuMy4xLTYuOCAwLTExLjUtMS44LTE1LjItNi00LjMtNC45LTMuOS0xMS0zLjItMTguMS43LTcgMy43LTcuNiAzLjctMTUgMC0zLjEtMi40LTkuNy0uMS0xMS40LjgtLjQgMS42LS42IDIuNS0uNm0wLTRjLTEuOCAwLTMuNC41LTQuNyAxLjQtMy41IDIuNi0yLjcgNy42LTIgMTEuNS4yIDEuMS40IDIuNC40IDMgMCAzLjEtLjYgNC41LTEuNSA2LjQtLjggMS45LTEuOSA0LjMtMi4yIDguMi0uNiA2LjktMS40IDE0LjYgNC4yIDIxLjEgNC40IDUuMSAxMC4yIDcuNCAxOC4yIDcuNC44IDAgMS43IDAgMi42LS4xIDE0LjktLjggMTcuNS00LjYgMTguMi03LjQuMy0xLjMuMy0yLjQuMi0zLjMuMy0uNS42LS45LjctMS4yLjctMS40IDEuNS00LjEuOS02LjUuMS0uMS4xLS4yLjItLjMgMS4xLTEuOCAxLjYtNC4yIDEuMy02LjQgNS4zLS44IDEyLjYtMi4zIDE0LjgtMy40IDIuOC0xLjQgNC42LTQuNiA0LjQtOC0uMi0zLjEtMi01LjYtNC43LTYuNi0uOS0uMy0yLS41LTMuMy0uNS0yLjQgMC01LjQuNS04LjQgMS0xLjMuMi0yLjYuNC0zLjcuNi00LjguNy0xMi4yIDEuNC0xNC43IDEuNy0uOS4xLTEuNy4yLTIuNS4yLTIuMi4yLTMuOS40LTUuMS40LS43IDAtLjktLjEtMS0uMS0uNS0uNC0uOS0uNy0uOS0yLjUtLjEtNS44LS42LTkuMi0zLjItMTIuOS0xLjktMi4xLTUtMy43LTguMi0zLjd6Ii8+PC9nPjwvc3ZnPg==");
	}
	
	.game-card>.thumbnail>.card-img-top {
		background-repeat: no-repeat;
		background-size: contain;
		background-position: 50%;
		background-image: url("data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iMTI4IiBoZWlnaHQ9IjEyOCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48c3R5bGU+LnN0MntmaWxsOiMyZjJmMmZ9PC9zdHlsZT48cGF0aCBkPSJNNjQgOC43QzcuMyA4LjcgNiA3Mi4yIDYgODQuOGMwIDEyLjYgMjYgMjIuOCA1OCAyMi44czU4LTEwLjIgNTgtMjIuOGMwLTEyLjYtMS4zLTc2LjEtNTgtNzYuMXoiIGZpbGw9IiNmY2MyMWIiLz48cGF0aCBkPSJNNDUuOSA2Ni41czIwLjEtNy43IDM0LjYgNy43IiBmaWxsPSJub25lIiBzdHJva2U9IiMyZjJmMmYiIHN0cm9rZS13aWR0aD0iNiIgc3Ryb2tlLWxpbmVjYXA9InJvdW5kIiBzdHJva2UtbWl0ZXJsaW1pdD0iMTAiLz48cGF0aCBjbGFzcz0ic3QyIiBkPSJNNDUuOCA0NS41Yy0zLjYtLjUtNi00LjMtNS41LTguNnMzLjktNy40IDcuNS02LjkgNiA0LjMgNS41IDguNmMtLjYgNC4zLTMuOSA3LjQtNy41IDYuOXpNODcuOCA0Mi45YzAtLjYtLjEtMS4xLS4yLTEuNi0uMS0uMy0uMy0uNi0uNi0uNy0xLjktLjktNi42LTIuOC05LjMtMy42LS40LS4xLS44IDAtMSAuMy0xLjMgMS41LTIuMSAzLjYtMiA1LjkuMSA0LjMgMy4yIDcuOCA2LjggNy43IDMuNSAwIDYuNC0zLjYgNi4zLTh6Ii8+PGc+PHBhdGggZD0iTTM3LjIgMTIxYy03LjUgMC0xMi42LTIuMS0xNi43LTYuNy01LTUuOC00LjMtMTMuMS0zLjctMTkuNi4zLTMuNiAxLjMtNS43IDIuMS03LjYuOS0yIDEuNi0zLjcgMS43LTcuMiAwLS44LS4yLTIuMS0uNC0zLjQtLjYtMy42LTEuNC03LjcgMS4yLTkuNi45LS43IDIuMS0xIDMuNS0xIDIuNSAwIDUuMSAxLjIgNi40IDMuMSAyLjEgMi45IDIuOCA1LjcgMi44IDExLjggMCAyLjUuNyAzLjQgMS44IDQuMi4zLjIuNy40IDIuMS40IDEuMyAwIDIuOS0uMiA1LjMtLjQuOC0uMSAxLjYtLjIgMi41LS4yIDIuNS0uMiAxMC0xIDE0LjgtMS43IDEuMi0uMiAyLjUtLjQgMy43LS42IDIuOS0uNSA1LjgtMSA4LTEgMS4xIDAgMiAuMSAyLjcuNCAyIC43IDMuMyAyLjUgMy40IDQuOC4yIDIuNi0xLjIgNS0zLjMgNi4xLTIuMSAxLjEtMTEuMSAyLjktMTYuNCAzLjUuMS4yLjIuMy4yLjUuNyAyIC40IDQuNy0uNyA2LjUtLjIuNC0uNS43LS43LjkgMSAxLjkuMyA0LjUtLjQgNi0uMi40LS41IDEtMS4xIDEuNS4zLjguNSAxLjguMSAzLjMtLjggMy40LTYuNCA1LjMtMTYuNCA1LjktLjkuMS0xLjcuMS0yLjUuMXoiIGZpbGw9IiNmYWMwMzYiLz48cGF0aCBjbGFzcz0ic3QyIiBkPSJNMjQuOCA2Ny45YzEuOCAwIDMuOC44IDQuOCAyLjMgMS44IDIuNiAyLjQgNC45IDIuNSAxMC43IDAgMy4xIDEgNC42IDIuNyA1LjguOC41IDEuOC43IDMuMi43IDEuOCAwIDQuMy0uMyA3LjktLjcgMi44LS4zIDEwLjItMSAxNC45LTEuNyAzLjctLjUgOC41LTEuNiAxMS41LTEuNi44IDAgMS41LjEgMiAuMyAzIDEuMSAyLjYgNS45LS4xIDcuMi0xLjkuOS0xMS43IDMtMTYuOSAzLjQtMy43LjMtNC41LjYtNC41LjgtLjIuNiAxLjYuNCAzIC45IDEuOS42IDEuOSA0LjIuNyA2LjEtLjggMS4zLTEuNy45LTEuNyAxLjcgMCAuMy41LjcuNyAxIC43IDEgLjQgMy4xLS4zIDQuNC0uMy41LS41IDEtMS4xIDEuMi0uNi4yLS43LjYtLjUgMS4yLjQuNy44IDEuNC40IDIuOS0uNiAyLjMtNi40IDMuOS0xNC42IDQuNC0uOCAwLTEuNi4xLTIuMy4xLTYuOCAwLTExLjUtMS44LTE1LjItNi00LjMtNC45LTMuOS0xMS0zLjItMTguMS43LTcgMy43LTcuNiAzLjctMTUgMC0zLjEtMi40LTkuNy0uMS0xMS40LjgtLjQgMS42LS42IDIuNS0uNm0wLTRjLTEuOCAwLTMuNC41LTQuNyAxLjQtMy41IDIuNi0yLjcgNy42LTIgMTEuNS4yIDEuMS40IDIuNC40IDMgMCAzLjEtLjYgNC41LTEuNSA2LjQtLjggMS45LTEuOSA0LjMtMi4yIDguMi0uNiA2LjktMS40IDE0LjYgNC4yIDIxLjEgNC40IDUuMSAxMC4yIDcuNCAxOC4yIDcuNC44IDAgMS43IDAgMi42LS4xIDE0LjktLjggMTcuNS00LjYgMTguMi03LjQuMy0xLjMuMy0yLjQuMi0zLjMuMy0uNS42LS45LjctMS4yLjctMS40IDEuNS00LjEuOS02LjUuMS0uMS4xLS4yLjItLjMgMS4xLTEuOCAxLjYtNC4yIDEuMy02LjQgNS4zLS44IDEyLjYtMi4zIDE0LjgtMy40IDIuOC0xLjQgNC42LTQuNiA0LjQtOC0uMi0zLjEtMi01LjYtNC43LTYuNi0uOS0uMy0yLS41LTMuMy0uNS0yLjQgMC01LjQuNS04LjQgMS0xLjMuMi0yLjYuNC0zLjcuNi00LjguNy0xMi4yIDEuNC0xNC43IDEuNy0uOS4xLTEuNy4yLTIuNS4yLTIuMi4yLTMuOS40LTUuMS40LS43IDAtLjktLjEtMS0uMS0uNS0uNC0uOS0uNy0uOS0yLjUtLjEtNS44LS42LTkuMi0zLjItMTIuOS0xLjktMi4xLTUtMy43LTguMi0zLjd6Ii8+PC9nPjwvc3ZnPg==");
	}
</style>  </head>
  <body>
    <div id="app">
      <nav class="navbar navbar-expand-lg navbar-dark navbar-light-halloween bg-dark navbar-static-top">
  <div class="container"><a href="/" class="navbar-brand"><img src="/images/bloxnobe.png" alt="Bloxrl"
        class="navbar-brandimg d-inline-block mr-2" style="width: auto;">
     <?=$sitename2?> </a> <button type="button" data-toggle="collapse" data-target="#navbar-collapse"
      aria-controls="navbar-collapse" aria-expanded="false" aria-label="Toggle navigation"
      class="navbar-toggler navbar-toggler-right"><span class="navbar-toggler-icon"></span></button>
    <div id="navbar-collapse" class="collapse navbar-collapse">
      <ul class="nav navbar-nav mr-auto">
                <li class="nav-item"><a href="/user/2952" class="nav-link">Profile</a></li>
        <li class="nav-item"><a href="/app/places" class="nav-link">Games</a></li>
        <li class="nav-item"><a href="/catalog/" class="nav-link">Catalog</a></li>
		        <li class="nav-item"><a href="/forum/home" class="nav-link">Forum</a></li>
                <li class="nav-item"><a href="/users" class="nav-link">Users</a></li>
                <li class="nav-item"><a href="https://blog.finobe.com/" class="nav-link">Blog</a></li>
						<li class="nav-item dropdown">
						<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"><strong>More</strong></a>
						<div class="navbar-nobelium-dropdown dropdown-menu">
							<a class="dropdown-item" href="javascript:void(0);">Wiki</a>
							<a class="dropdown-item" href="/videos">Videos</a>
						</div>
					</li>
		              </ul>
            <ul class="nav navbar-nav my-2 my-lg-0">
				<li class="nav-item">
					<a href="/app/inbox" class="nav-link">
						<i class="far align-middle fa-envelope mt-1 mr-1"></i>
            					</a>
				</li>
				<li class="nav-item dropdown dropdown-notifications">
					<a class="nav-link dropdown-toggle" href="#"  data-toggle="dropdown" aria-haspopup="true"
						aria-expanded="false">
						<i class="far fa-bell align-middle mr-1"></i>
            						<span class="caret"></span>
					</a>
					<div class="dropdown-menu dropdown-menu-right">
						<div class="dropdown-header">
							<span class="align-middle">Notifications</span>
              						</div>
						<a href="/My/Messages/Inbox.aspx" class="dropdown-item" id="notification-markall"><?=$message?></a>
						<div class="dropdown-divider"></div>
						<div class="navbar-notification-list">
																				</div>
					</div>
				</li>
				<li class="nav-item dropdown">
					<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true"
						aria-expanded="false">
						<i class="far fa-users align-middle" aria-hidden="true"></i>
													<span class="badge badge-danger badge-notification">idk</span>
              								</a>
					<div class="navbar-nobelium-dropdown dropdown-menu dropdown-menu-right">
						<a class="dropdown-item" href="/My/FriendRequests.aspx">
							Incoming
														<span class="badge badge-danger badge-notification">idk</span>
              									</a>
						<a class="dropdown-item" href="/Friends.aspx?UserID=<?= $USER['id'] ?>">Friends</a>
					</div>
				</li>
                <script>
                  $(document).ready(function() {
                    var time = '2025-10-31 17:25:34';
                
                    var userTimezone = Intl.DateTimeFormat().resolvedOptions().timeZone;
                    var userLocalTime = new Date(time);
                    var userLocalOffset = userLocalTime.getTimezoneOffset();
                    userLocalTime = new Date(userLocalTime.getTime() - userLocalOffset);
                
                    function updateCountdown() {
                      var targetDate = userLocalTime.getTime();
                      var now = new Date().getTime();
                      var distance = targetDate - now;
                
                      if (distance <= 0) {
                        clearInterval(interval);
						if($('[x-placement="bottom"]').find('.tooltip-inner').text().includes('s remaining')) {
                        	$('[x-placement="bottom"]').find('.tooltip-inner').text('1313 - 0h 0m 0s remaining');
						}
						$('[title="Diu"]').attr('data-original-title', '1313 - 0h 0m 0s remaining');
                        return;
                      }
                      
                      var hours = Math.abs(Math.floor((distance % (1000 * 60 * 60 * 24)) / (1000 * 60 * 60)));
                      var minutes = Math.abs(Math.floor((distance % (1000 * 60 * 60)) / (1000 * 60)));
                      var seconds = Math.abs(Math.floor((distance % (1000 * 60)) / 1000));
                
                      var countdownText = hours + 'h ' + minutes + 'm ' + seconds + 's remaining';
                      
					  if($('[x-placement="bottom"]').find('.tooltip-inner').text().includes('s remaining')) {
                      	$('[x-placement="bottom"]').find('.tooltip-inner').text("1313 - " + countdownText);
					  }
					  $('[data-original-title="Diu"]').attr('data-original-title', '1313 - ' + countdownText);
					  $('#test[data-toggle="tooltip"]').attr('data-original-title', '1313 - ' + countdownText);
                    }
                
                    updateCountdown();
                
                    setInterval(updateCountdown, 1000);
                  });
                </script>
				<li id="test" data-animation="false" data-toggle="tooltip" data-placement="bottom" title="Diu" data-original-title="1313 - 0h 0m 0s remaining" class="nav-item n-money-text" ><a href="/My/AccountBalance.aspx" class="nav-link"><img src="/images/Robux.png" title="Rlbux" class="img-responsive align-middle "><?=$_USER['bux']?></a></li>
							<li class="nav-item dropdown">
							<a class="nav-link dropdown-toggle" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false"
								><i class="far align-middle fa-user mr-1"></i> <?=htmlspecialchars($_USER['username'])?>
							<span class="caret"></span>
						</a>
						<div class="navbar-nobelium-dropdown dropdown-menu dropdown-menu-right">
							<a class="dropdown-item" href="/"><i class="far align-middle fa-fw fa-plus mr-1"></i> Create</a>
							<a class="dropdown-item" href="/"><i class="far align-middle fa-fw fa-user mr-1"></i> Character</a>
							<a class="dropdown-item" href="/User.aspx"><i
									class="far align-middle fa-fw fa-wrench mr-1"></i> Settings</a>
                            <a class="dropdown-item" href="/invites"><i
									class="far align-middle fa-fw fa-user-plus mr-1"></i> Invites</a>
							<a class="dropdown-item" href="/LogoutRequest.aspx"></i> Logout</a>
							<form id="logout-form" action="/logout" method="POST" style="display: none;">
								<input type="hidden" name="_token" value="48nlKGHZuWzl27PHf4StWQpwVhqFzqfsUTPRIf4G">
							</form>
						</div>
					</li>
				</ul>
          </div>
  </div>
</nav>
<div class="nav-scroller navbar-dark bg-dark">
	<div class="container">
		<nav class="nav nav-underline nav-scroller-inner">
			<a class="nav-link" href="/create"><i class="far align-middle fa-fw fa-plus mr-1"></i> Create</a>
			<a class="nav-link" href="/app/character"><i class="far align-middle fa-fw fa-user mr-1"></i> Character</a>
			<a class="nav-link" href="/trades"><i class="far fa-fw align-middle fa-exchange-alt mr-1"></i> Trades</a>
		</nav>
	</div>
</div>
<div class="alert alert-success alert-skinny my-0 text-center">
	<p class="mb-0" style="color: white;">christmas is near, i can feel it.!</p>
</div>
