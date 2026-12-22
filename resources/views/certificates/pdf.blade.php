<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Certificate of Completion</title>
    <style>
        @page { margin: 0; }
        body { font-family: 'DejaVu Sans', sans-serif; margin: 0; padding: 0; background: #fff; }
        .certificate {
            width: 297mm; height: 210mm;
            padding: 15mm;
            box-sizing: border-box;
            position: relative;
            background: #f8fafc;
        }
        .border-outer {
            border: 3px solid #102a43;
            padding: 8mm;
            height: 100%;
            box-sizing: border-box;
        }
        .border-inner {
            border: 1px solid #38b2ac;
            padding: 12mm;
            height: 100%;
            box-sizing: border-box;
            position: relative;
        }
        .header { text-align: center; margin-bottom: 4mm; }
        .logo-circle {
            display: inline-block;
            width: 60px; height: 60px;
            border-radius: 50%;
            background: #102a43;
            color: #fff;
            line-height: 60px;
            font-size: 22px;
            font-weight: bold;
        }
        .academy-name {
            font-size: 20px;
            font-weight: bold;
            color: #102a43;
            margin-top: 3mm;
            letter-spacing: 1px;
        }
        .tagline {
            font-size: 11px;
            color: #627d98;
            margin-top: 1mm;
        }
        .title {
            text-align: center;
            font-size: 36px;
            color: #102a43;
            font-weight: bold;
            margin-top: 6mm;
            letter-spacing: 2px;
        }
        .subtitle {
            text-align: center;
            font-size: 13px;
            color: #627d98;
            margin-top: 2mm;
            text-transform: uppercase;
            letter-spacing: 3px;
        }
        .recipient {
            text-align: center;
            margin-top: 8mm;
        }
        .recipient-name {
            font-size: 34px;
            color: #102a43;
            font-weight: bold;
            font-style: italic;
            border-bottom: 1px solid #38b2ac;
            display: inline-block;
            padding: 0 8mm 2mm;
        }
        .text {
            text-align: center;
            font-size: 13px;
            color: #334e68;
            margin-top: 6mm;
            line-height: 1.6;
        }
        .course-title {
            font-size: 18px;
            color: #102a43;
            font-weight: bold;
            margin-top: 3mm;
        }
        .footer {
            position: absolute;
            bottom: 12mm;
            left: 12mm;
            right: 12mm;
            display: table;
            width: calc(100% - 24mm);
        }
        .footer-cell {
            display: table-cell;
            width: 33%;
            text-align: center;
            vertical-align: bottom;
        }
        .sig-line {
            border-top: 1px solid #102a43;
            margin: 0 8mm;
            padding-top: 2mm;
            font-size: 10px;
            color: #627d98;
        }
        .cert-number {
            font-size: 10px;
            color: #627d98;
            margin-top: 2mm;
        }
        .verification {
            font-size: 9px;
            color: #829ab1;
            margin-top: 1mm;
        }
        .watermark {
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%) rotate(-30deg);
            font-size: 120px;
            color: rgba(56, 178, 172, 0.04);
            font-weight: bold;
            z-index: 0;
        }
    </style>
</head>
<body>
<div class="certificate">
    <div class="border-outer">
        <div class="border-inner">
            <div class="watermark">ARA</div>

            <div class="header">
                <div class="logo-circle">AR</div>
                <div class="academy-name">ADVANCE RESUSCITATION ACADEMY</div>
                <div class="tagline">Professional Medical Education</div>
            </div>

            <div class="title">CERTIFICATE</div>
            <div class="subtitle">of completion</div>

            <div class="recipient">
                <div class="recipient-name">{{ $certificate->user->name }}</div>
            </div>

            <div class="text">
                has successfully completed the course
                <div class="course-title">{{ $certificate->course->title }}</div>
                on this day, {{ $certificate->issued_at->format('F j, Y') }}.
            </div>

            <div class="footer">
                <div class="footer-cell">
                    <div class="cert-number">{{ $certificate->certificate_number }}</div>
                    <div class="sig-line">Certificate Number</div>
                </div>
                <div class="footer-cell">
                    <div class="cert-number">{{ $certificate->issued_at->format('M j, Y') }}</div>
                    <div class="sig-line">Date Issued</div>
                </div>
                <div class="footer-cell">
                    <div class="cert-number">{{ $certificate->verification_code }}</div>
                    <div class="verification">Verify at {{ url('/verify-certificate') }}</div>
                    <div class="sig-line">Verification Code</div>
                </div>
            </div>
        </div>
    </div>
</div>
</body>
</html>