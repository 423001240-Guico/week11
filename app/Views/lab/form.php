<!DOCTYPE html>
<html>
<head>
    <title>Week 11 Activity: The Anti-Hacker Lab</title>

    <style>

        *{
            box-sizing:border-box;
        }

        body{
            margin:0;
            min-height:100vh;
            display:flex;
            justify-content:center;
            align-items:center;
            font-family:'Segoe UI', sans-serif;

            background:
            linear-gradient(135deg,
            #ffe4f1 0%,
            #ffc2de 25%,
            #ff9ac7 50%,
            #f06292 75%,
            #d81b60 100%);
        }

        .card{
            width:100%;
            max-width:750px;
            background:#fff5fa;
            border-radius:32px;
            padding:45px;
            text-align:center;

            box-shadow:
            0 15px 40px rgba(216,27,96,0.25);

            border:3px solid rgba(255,255,255,0.4);

            backdrop-filter:blur(10px);
        }

        h1{
            margin:0;
            font-size:42px;
            color:#c2185b;
            font-weight:900;
            line-height:1.2;
        }

        .subtitle{
            margin-top:14px;
            color:#ad1457;
            font-size:17px;
            margin-bottom:35px;
            font-weight:500;
        }

        .panel{
            background:white;
            border-radius:24px;
            padding:28px;
            box-shadow:
            inset 0 0 0 2px #ffd1e6;
        }

        form{
            display:flex;
            gap:12px;
        }

        input{
            flex:1;
            padding:16px;
            border-radius:16px;
            border:2px solid #f8bbd0;
            font-size:16px;
            outline:none;
            background:#fffafd;
            transition:0.3s;
        }

        input:focus{
            border-color:#ec407a;
            box-shadow:0 0 0 5px rgba(236,64,122,0.15);
        }

        button{
            padding:16px 26px;
            border:none;
            border-radius:16px;

            background:
            linear-gradient(135deg,#ff4f9a,#d81b60);

            color:white;
            font-weight:800;
            cursor:pointer;
            font-size:15px;
            transition:0.3s;
        }

        button:hover{
            transform:translateY(-2px);
            box-shadow:0 10px 20px rgba(216,27,96,0.25);
        }

        .output{
            margin-top:25px;

            background:
            linear-gradient(135deg,#ff5fa2,#d81b60);

            color:white;
            padding:24px;
            border-radius:20px;
            text-align:left;
        }

        .output h3{
            margin-top:0;
            color:#fff0f6;
            font-size:20px;
        }

        code{
            color:white;
            word-break:break-all;
            font-size:15px;
        }

        .footer{
            margin-top:28px;
            display:flex;
            justify-content:center;
            gap:12px;
            flex-wrap:wrap;
        }

        .tag{
            background:#ffd1e6;
            color:#c2185b;
            padding:10px 16px;
            border-radius:999px;
            font-size:13px;
            font-weight:700;
        }

    </style>
</head>

<body>

<div class="card">

    <h1>
        Week 11 Activity:<br>
        The Anti-Hacker Lab
    </h1>

    <p class="subtitle">
        Advanced Web Development • CI4 Security Implementation
    </p>

    <div class="panel">

        <form method="post" action="<?= site_url('submit') ?>">

            <?= csrf_field() ?>

            <input
                type="text"
                name="user_input"
                placeholder="Try: <script>alert('Hacked')</script>"
            >

            <button type="submit">
                TEST
            </button>

        </form>

        <?php if (isset($user_input)): ?>

            <div class="output">

                <h3>Protected Output</h3>

                <code>
                    <?= esc($user_input) ?>
                </code>

            </div>

        <?php endif; ?>

    </div>

    <div class="footer">

        <div class="tag">CSRF Active</div>

        <div class="tag">XSS Escaping Enabled</div>

        <div class="tag">CodeIgniter 4</div>

    </div>

</div>

</body>
</html>