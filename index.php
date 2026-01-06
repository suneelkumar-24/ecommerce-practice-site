<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.13.1/font/bootstrap-icons.min.css">
    <title>Document</title>

    <style>
        :root {
            --primary-color: #93BFC7;
            --secondary-color: #ABE7B2;
            --third-color: #CBF3BB;
            --fourth-color: #ECF4E8;
            --fontstyle: Arial, Helvetica, sans-serif;
        }
        /* body */
        * {
            /* background-color: white; */
            margin: 0;
            padding: 0;
            box-sizing: border-box;
            font-family: var(--fontstyle);
        }

        header {
            margin: auto;
            border-radius: 50px;
            width: 90%;
            margin-top: 10px;
            /* border: 2px solid black; */
            height: 70px;
            background-color: var(--fourth-color);
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        #menu ul {
            display: flex;
            gap: 20px;
        }

        #menu ul li {
            list-style-type: none;
        }

        #menu ul li a {
            position: relative;
            text-decoration: none;
            color: #333;
            font-size: 20px;
        }

        #menu ul li a::after {
            content: '';
            position: absolute;
            bottom: 0;
            left: 0;
            width: 0;
            height: 2px;
            background: blue;
            transition: width 0.5s;
        }

        #menu ul li a:hover::after {
            width: 100%;
        }

        #logo img {
            margin-top: 10px;
            width: 180px;
            height: 150px;
        }

        #circular-btn {
            border: 2px solid var(--primary-color);
            width: 30px;
            height: 30px;
            background-color: var(--secondary-color);
            border-radius: 50%;
            /* border-color: ; */
            /* margin: auto; */
            display: flex;
            justify-content: center;
            align-items: center;
            /* cursor: pointer; */
        }

        #action-bar {
            /* border: 2px solid black; */
            display: flex;
            gap: 10px;
            /* margin-right: 13px; */
            padding-right: 10px;
        }

        #search-div {
            display: flex;
            justify-content: center;
            align-items: center;
            /* border: 2px solid black; */
        }

        #search-div input {
            border: 2px solid var(--primary-color);
            padding-left: 10px;
            /* width: 100%; */
            height: 100%;
            border-radius: 20px;
            outline: none;
            /* border-style: none; */
            /* border-top-left-radius: 50; */
        }

        #search-div span {
            position: relative;
            right: 30px;

        }

        a:active {
            color: black;
        }

        #menu ul li a:hover {
            color: blue;
        }
       
    </style>

</head>

<body>
    <header>
        <div id="logo">
            <img src="logo.png" alt="">
        </div>

        <div id="menu">
            <ul>
                <li><a href="">Sale</a></li>
                <li><a href="">New In</a></li>
                <li><a href="">Men</a></li>
                <li><a href="">Women</a></li>
                <li><a href="">Kids</a></li>
            </ul>
        </div>

        <div id="action-bar">
            <div id="search-div">
                <input type="text" placeholder="Search">
                <span><i class="bi bi-search"></i></span>
            </div>
            <div id="circular-btn"><a href=""><i class="bi bi-person-fill-gear"></i></a></div>
            <div id="circular-btn"><a href=""><i class="bi bi-cart-dash"></i></a></div>
        </div>
    </header>
</body>

</html>