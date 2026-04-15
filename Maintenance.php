<?php
require_once($_SERVER["DOCUMENT_ROOT"] . "/maincore/config.php");

if (!$loggedin || $_USER['user_admin'] !== 'Administrator') {
    ?>
    <?php require_once $_SERVER["DOCUMENT_ROOT"]."/maincore/thingy.php"; ?>
        <title>Bloxrl : Maintenance</title>
        <style>
            body {
                background-color: #0d0d0d;
                color: #f2f2f2;
                font-family: "Source Sans Pro", Verdana, sans-serif;
                margin: 0;
                padding: 0;
            }

            .container {
                width: 900px;
                margin: 50px auto;
                text-align: center;
            }

            .container img.logo {
                display: block;
                margin: 0 auto 30px auto;
                width: 300px;
                filter: drop-shadow(0 0 10px #fff3);
            }

            .content {
                background-color: #111;
                border: 1px solid #222;
                border-radius: 8px;
                padding: 40px;
                box-shadow: 0 0 20px #000;
            }

            .content p {
                color: #ccc;
                font-size: 15px;
                line-height: 1.6;
                letter-spacing: 0.2px;
            }

            .content img {
                width: 450px;
                border-radius: 6px;
                border: 1px solid #333;
                box-shadow: 0 0 10px #000;
            }

            footer {
                text-align: center;
                font-size: 10px;
                color: #555;
                margin-top: 50px;
            }

            footer a {
                color: #888;
                text-decoration: none;
            }

            footer a:hover {
                color: #ccc;
            }
        </style>
    </head>
    <body>
        <div class="container">
            <img class="logo" src="/images/bloxrl.png" alt="Bloxrl Logo">

            <div class="content">
                <p>
                    <img src="/images/maintenance.jpg" alt="Offline" id="ctl00_cphRoblox_imgRobloxTeam"/>
                </p>
                <p>
                    The site is currently offline for maintenance and upgrades.<br>
                    Please check back soon!
                </p>
            </div>

            <footer>
                <?php require_once($_SERVER["DOCUMENT_ROOT"]."/maincore/footer.php"); ?>
            </footer>
        </div>
    </body>
    </html>
    <?php
    exit;
}

?>