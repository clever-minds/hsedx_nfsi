<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Verified Certificate</title>

    <style>
        body {
            background: #f4f6f8;
            font-family: "Helvetica Neue", Arial, sans-serif;
        }

        .certificate {
            width: 1100px;
            height: 620px;
            margin: 40px auto;
            padding: 50px;
            box-sizing: border-box;
            position: relative;

            background-size: cover;
            background-position: center;
            background-repeat: no-repeat;
        }

        /* LEFT */
        .left {
            width: 60%;
        }

        .verified {
            color: #29c531ff;
            font-size: 50px;
            letter-spacing: 2px;
        }

        .verified span {
            display: block;
            font-size: 18px;
            letter-spacing: 2px;
            color: #29c531ff;
            margin-top: 4px;
        }

        .line {
            font-size: 14px;
            color: #444;
            margin-top: 30px;
        }

        .name {
            font-size: 34px;
            font-weight: 700;
            margin: 15px 0;
        }

        .course {
            font-size: 18px;
            font-weight: 600;
            margin: 15px 0;
            line-height: 1.4;
        }

        .desc {
            max-width: 500px;
            font-size: 14px;
            color: #444;
            margin-top: 15px;
        }

        /* RIGHT */
        .right {
            position: absolute;
            top: 20%;
            right: 50px;
            text-align: right;
        }

        .brand {
            font-size: 36px;
            font-weight: 700;
            color: #0b1f44;
        }

        .signature {
            margin-top: 70px;
        }

        .signature img {
            height: 45px;
        }

        .sig-name {
            font-weight: 600;
            margin-top: 5px;
        }

        .sig-title {
            font-size: 12px;
            color: #666;
        }

        /* BOTTOM */
        .bottom {
            position: absolute;
            bottom: 10px;
            left: 50px;
            right: 50px;
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .issue {
            font-size: 12px;
            color: #666;
            text-align: right;
        }
        .sig-text {
            font-family:
            'Lucida Handwriting',
            'Monotype Corsiva',
            'Segoe Print',
            'Bradley Hand',
            'Apple Chancery',
            'Snell Roundhand',
            'Zapfino',
            'Comic Sans MS',
            cursive;
         font-size: 23px;
          font-weight: 500;
          color: #222;
          letter-spacing: 1px;
          margin-bottom: 1px;
      }
      .square-frame {
        width: 150px;
        height: 190px;
        object-fit: cover; /* image ko crop kar ke fit karega */
        border: 3px solid #d9291e;
        border-radius: 10px; /* optional rounded corners */
    }
        
    </style>
</head>
<body>

<div class="certificate"
     style="background-image: url({{ asset('assets/img/design-4.jpg') }});">

    <!-- LEFT CONTENT -->
      <div class="verified">
            VERIFIED</br>
           <span>CERTIFICATE OF ACHIEVEMENT</span>
        </div>
    <div class="left" style="margin-top:5%">
     

      
                 <p>{!! nl2br($certificateText) !!}</p>

    </div>

    <!-- RIGHT CONTENT -->
<div class="right">
    <div class="right-div">
        <img 
            src="{{ Auth::user()->image 
                    ? asset('assets/img/users/' . Auth::user()->image) 
                    : asset('assets/img/default-user.png') }}" 
           class="square-frame"
 >
    </div>
</div>


    <!-- BOTTOM -->
    <div class="bottom">
    <div class="edx">
        <!-- agar edX logo chahiye to yahan image -->
        <!-- <img src="{{ asset('assets/img/edx.png') }}" height="35"> -->
    </div>

    <div class="issue">
        <div class="sig-text">Mr Thakor</div>

        <h3 class="verified-text">
            Mr Thakor </br>
            Sample Occupation
        </h3>
    </div>
</div>


</div>

</body>
</html>
