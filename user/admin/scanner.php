<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Scanner</title>
  <!-- Theme style -->
  <link rel="stylesheet" href="../assets/css/adminlte.min.css">
  <link rel="stylesheet" href="../assets/css/buttons.bootstrap4.min.css">
</head>
<body>
    <h3>Scanner</h3>
    <div id="qr-reader" style="width: 100%;"></div>


    <script src="../assets/js/jquery/jquery.min.js"></script>
    <script src="../assets/js/camcoder/html5-qrcode.min.js" type="text/javascript"></script>
    <script src="../assets/js/camcoder/quagga.min.js"></script>

    <script type="text/javascript">
        var _scannerIsRunning = false;

        function startScanner() {
            Quagga.init({
                inputStream: {
                    name: "Live",
                    type: "LiveStream",
                    target: document.querySelector('#qr-reader__scan_region'),
                    constraints: {
                        width: 320,
                        height: 240,
                        facingMode: "environment"
                    },
                },
                decoder: {
                    readers: [
                        "code_128_reader",
                        "ean_reader",
                        "ean_8_reader",
                        "code_39_reader",
                        "code_39_vin_reader",
                        "codabar_reader",
                        "upc_reader",
                        "upc_e_reader",
                        "i2of5_reader"
                    ],
                    debug: {
                        showCanvas: true,
                        showPatches: true,
                        showFoundPatches: true,
                        showSkeleton: true,
                        showLabels: true,
                        showPatchLabels: true,
                        showRemainingPatchLabels: true,
                        boxFromPatches: {
                            showTransformed: true,
                            showTransformedBox: true,
                            showBB: true
                        }
                    }
                },

            }, function (err) {
                if (err) {
                    console.log(err);
                    return
                }

                console.log("Initialization finished. Ready to start");
                Quagga.start();

                // Set flag to is running
                _scannerIsRunning = true;
            });

            Quagga.onProcessed(function (result) {
                var drawingCtx = Quagga.canvas.ctx.overlay,
                drawingCanvas = Quagga.canvas.dom.overlay;

                if (result) {
                    if (result.boxes) {
                        drawingCtx.clearRect(0, 0, parseInt(drawingCanvas.getAttribute("width")), parseInt(drawingCanvas.getAttribute("height")));
                        result.boxes.filter(function (box) {
                            return box !== result.box;
                        }).forEach(function (box) {
                            Quagga.ImageDebug.drawPath(box, { x: 0, y: 1 }, drawingCtx, { color: "green", lineWidth: 2 });
                        });
                    }

                    if (result.box) {
                        Quagga.ImageDebug.drawPath(result.box, { x: 0, y: 1 }, drawingCtx, { color: "#00F", lineWidth: 2 });
                    }

                    if (result.codeResult && result.codeResult.code) {
                        Quagga.ImageDebug.drawPath(result.line, { x: 'x', y: 'y' }, drawingCtx, { color: 'red', lineWidth: 3 });
                    }
                }
            });


            Quagga.onDetected(function (result) {
                //alert("Barcode detected and processed : [" + result.codeResult.code + "]", result);

                var code = result.codeResult.code;
                if (window.opener != null && !window.opener.closed) {
                   window.opener.document.getElementById('qr').value=code;
                   window.close();
                 }
            });
        }

        function onScanSuccess(decodedText, decodedResult) {
            var code = decodedText;
            if (window.opener != null && !window.opener.closed) {
              if(code !== null){
                window.opener.document.getElementById('qr').value=code;
                window.opener.document.getElementById('feedback').innerHTML='Scanned Successfully!';
                window.opener.document.getElementById('feedback').style.color="#009900";
                window.opener.document.getElementById('btnQR').removeAttribute('disabled');
              }
              else{
                window.opener.document.getElementById('feedback').innerHTML='Scanning Failed!';
                window.opener.document.getElementById('feedback').style.color="#990000";
                window.opener.document.getElementById('btnQR').setAttribute('disabled', true);
              }
               window.close();
            }
        }

        var html5QrcodeScanner = new Html5QrcodeScanner(
            "qr-reader", { fps: 10, qrbox: 250 });
        html5QrcodeScanner.render(onScanSuccess); 

        $(document).ready(function(){
          //$('#qr-reader__dashboard_section_csr button').addClass('btn').addClass('btn-primary');
          $('#qr-reader__dashboard_section_csr button').trigger('click');
          $('#qr-reader img').css({'display': 'none'});
          startScanner();
        });   
    </script>
    </body>
</html>