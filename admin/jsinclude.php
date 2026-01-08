    <script src="<?php echo VENDOR_URL;?>js/global.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/popper.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/moment.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/bootstrap.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/simplebar.min.js?v=<?php echo time();?>"></script>
    <script src='<?php echo VENDOR_URL;?>js/daterangepicker.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/jquery.stickOnScroll.js?v=<?php echo time();?>'></script>
    <script src="<?php echo VENDOR_URL;?>js/tinycolor-min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/config.js"></script>
    <script src="<?php echo VENDOR_URL;?>js/d3.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/topojson.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/datamaps.all.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/datamaps-zoomto.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/datamaps.custom.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/Chart.min.js?v=<?php echo time();?>"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/toastr.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@10.12.5/dist/sweetalert2.min.js"></script>
    <script>
      /* defind global options */
      Chart.defaults.global.defaultFontFamily = base.defaultFontFamily;
      Chart.defaults.global.defaultFontColor = colors.mutedColor;
    </script>
    <script src="<?php echo VENDOR_URL;?>js/gauge.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/jquery.sparkline.min.js?v=<?php echo time();?>"></script>
    <script src="<?php echo VENDOR_URL;?>js/apexcharts.min.js"></script>
    <script src="<?php echo VENDOR_URL;?>js/apexcharts.custom.js?v=<?php echo time();?>"></script>
    <script src='<?php echo VENDOR_URL;?>js/jquery.mask.min.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/select2.min.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/jquery.steps.min.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/jquery.validate.min.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/jquery.timepicker.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/dropzone.min.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/uppy.min.js?v=<?php echo time();?>'></script>
    <script src='<?php echo VENDOR_URL;?>js/quill.min.js?v=<?php echo time();?>'></script>
    
    
    <script>
      $('.select2').select2(
      {
        theme: 'bootstrap4',
      });
      $('.select2-multi').select2(
      {
        multiple: true,
        theme: 'bootstrap4',
      });
      $('.drgpicker').daterangepicker(
      {
        singleDatePicker: true,
        timePicker: false,
        showDropdowns: true,
        locale:
        {
          format: 'MM/DD/YYYY'
        }
      });
      $('.time-input').timepicker(
      {
        'scrollDefault': 'now',
        'zindex': '9999' /* fix modal open */
      });
      /** date range picker */
      if ($('.datetimes').length)
      {
        $('.datetimes').daterangepicker(
        {
          timePicker: true,
          startDate: moment().startOf('hour'),
          endDate: moment().startOf('hour').add(32, 'hour'),
          locale:
          {
            format: 'M/DD hh:mm A'
          }
        });
      }
      var start = moment().subtract(29, 'days');
      var end = moment();

      function cb(start, end)
      {
        $('#reportrange span').html(start.format('MMMM D, YYYY') + ' - ' + end.format('MMMM D, YYYY'));
      }
      $('#reportrange').daterangepicker(
      {
        startDate: start,
        endDate: end,
        ranges:
        {
          'Today': [moment(), moment()],
          'Yesterday': [moment().subtract(1, 'days'), moment().subtract(1, 'days')],
          'Last 7 Days': [moment().subtract(6, 'days'), moment()],
          'Last 30 Days': [moment().subtract(29, 'days'), moment()],
          'This Month': [moment().startOf('month'), moment().endOf('month')],
          'Last Month': [moment().subtract(1, 'month').startOf('month'), moment().subtract(1, 'month').endOf('month')]
        }
      }, cb);
      cb(start, end);
      $('.input-placeholder').mask("00/00/0000",
      {
        placeholder: "__/__/____"
      });
      $('.input-zip').mask('00000-000',
      {
        placeholder: "____-___"
      });
      $('.input-money').mask("#.##0,00",
      {
        reverse: true
      });
      $('.input-phoneus').mask('(000) 000-0000');
      $('.input-mixed').mask('AAA 000-S0S');
      $('.input-ip').mask('0ZZ.0ZZ.0ZZ.0ZZ',
      {
        translation:
        {
          'Z':
          {
            pattern: /[0-9]/,
            optional: true
          }
        },
        placeholder: "___.___.___.___"
      });
      // editor
      var editor = document.getElementById('editor');
      if (editor)
      {
        var toolbarOptions = [
          [
          {
            'font': []
          }],
          [
          {
            'header': [1, 2, 3, 4, 5, 6, false]
          }],
          ['bold', 'italic', 'underline', 'strike'],
          ['blockquote', 'code-block'],
          [
          {
            'header': 1
          },
          {
            'header': 2
          }],
          [
          {
            'list': 'ordered'
          },
          {
            'list': 'bullet'
          }],
          [
          {
            'script': 'sub'
          },
          {
            'script': 'super'
          }],
          [
          {
            'indent': '-1'
          },
          {
            'indent': '+1'
          }], // outdent/indent
          [
          {
            'direction': 'rtl'
          }], // text direction
          [
          {
            'color': []
          },
          {
            'background': []
          }], // dropdown with defaults from theme
          [
          {
            'align': []
          }],
          ['clean'] // remove formatting button
        ];
        var quill = new Quill(editor,
        {
          modules:
          {
            toolbar: toolbarOptions
          },
          theme: 'snow'
        });
      }
      // Example starter JavaScript for disabling form submissions if there are invalid fields
      (function()
      {
        'use strict';
        window.addEventListener('load', function()
        {
          // Fetch all the forms we want to apply custom Bootstrap validation styles to
          var forms = document.getElementsByClassName('needs-validation');
          // Loop over them and prevent submission
          var validation = Array.prototype.filter.call(forms, function(form)
          {
            form.addEventListener('submit', function(event)
            {
              if (form.checkValidity() === false)
              {
                event.preventDefault();
                event.stopPropagation();
              }
              form.classList.add('was-validated');
            }, false);
          });
        }, false);
      })();
    </script>
    <script>
      var uptarg = document.getElementById('drag-drop-area');
      if (uptarg)
      {
        var uppy = Uppy.Core().use(Uppy.Dashboard,
        {
          inline: true,
          target: uptarg,
          proudlyDisplayPoweredByUppy: false,
          theme: 'dark',
          width: 770,
          height: 210,
          plugins: ['Webcam']
        }).use(Uppy.Tus,
        {
          endpoint: 'https://master.tus.io/files/'
        });
        uppy.on('complete', (result) =>
        {
          console.log('Upload complete! We’ve uploaded these files:', result.successful)
        });
      }
    </script>
    <script src="<?php echo VENDOR_URL;?>js/apps.js?v=<?php echo time();?>"></script>
    <!-- Global site tag (gtag.js) - Google Analytics -->
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-56159088-1"></script>
    <script>
      window.dataLayer = window.dataLayer || [];

      function gtag()
      {
        dataLayer.push(arguments);
      }
      gtag('js', new Date());
      gtag('config', 'UA-56159088-1');
    </script>






