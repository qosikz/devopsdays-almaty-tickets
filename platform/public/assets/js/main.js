$(document).ready(function () {
    $("#checkbox-1").change(function () {

        if($("#checkbox-1").is(":checked")) {
            $("input[name=\"address_ur[country_code]\"]").val($("input[name=\"address_fact[country_code]\"]").val());
            $("input[name=\"address_ur[country_name]\"]").val($("input[name=\"address_fact[country_name]\"]").val());
            $("input[name=\"address_ur[region]\"]").val($("input[name=\"address_fact[region]\"]").val());
            $("input[name=\"address_ur[city]\"]").val($("input[name=\"address_fact[city]\"]").val());
            $("input[name=\"address_ur[street]\"]").val($("input[name=\"address_fact[street]\"]").val());
            $("input[name=\"address_ur[house]\"]").val($("input[name=\"address_fact[house]\"]").val());
            $("input[name=\"address_ur[office]\"]").val($("input[name=\"address_fact[office]\"]").val());

            $(".ur-data").addClass('is-dirty');
        }else {
            $("input[name=\"address_ur[country_code]\"]").val('');
            $("input[name=\"address_ur[country_name]\"]").val('');
            $("input[name=\"address_ur[region]\"]").val('');
            $("input[name=\"address_ur[city]\"]").val('');
            $("input[name=\"address_ur[street]\"]").val('');
            $("input[name=\"address_ur[house]\"]").val('');
            $("input[name=\"address_ur[office]\"]").val('');

            $(".ur-data").removeClass('is-dirty');
        }
        console.log($("#checkbox-1").is(":checked"));
    })

    $(".employee_destroy").click(function () {
        console.log($(this).attr('data-id'));
        id = $(this).attr('data-id');

        Swal.fire({
        title: 'Архивировать пользователя?',
        text: "Вы хотите архивировать учетку пользоателя?",
        icon: 'warning',
        showCancelButton: true,
        confirmButtonColor: '#3085d6',
        cancelButtonColor: '#d33',
        confirmButtonText: 'Да',
        cancelButtonText: 'Отмена'
    }).then((result) => {
        if (result.isConfirmed) {
            console.log($(this).attr('data-id'));

            $.ajax({
                url: '/employees/' + id,
                type: 'POST',
                data: {
                    _method:"DELETE",
                    '_token' : $('meta[name="csrf-token"]').attr('content'),
                    'id' : id
                },
                success: function(result) {
                    console.log(result)
                    window.location.reload();
                }
            });
        }
    })
    })

    $(document).on('click', '.employee_send_password', function(){
        console.log($(this).attr('data-id'));
        id = $(this).attr('data-id');

        Swal.fire({
            title: 'Отправить логин и пароль пользователю?',
            text: "Вы хотите отправить логин и пароль в почту пользователя для платформы https://clients.egs.kz?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#54d630',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Да',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log($(this).attr('data-id'));

                $.ajax({
                    url: '/employees/' + id + '/send-password',
                    type: 'POST',
                    data: {
                        _method:"POST",
                        '_token' : $('meta[name="csrf-token"]').attr('content'),
                        'id' : id
                    },
                    success: function(result) {
                        console.log(result)
                    
                    }
                });
            }
        })
    })

    $(".user_destroy").click(function () {
        console.log($(this).attr('data-id'));
        id = $(this).attr('data-id');

        Swal.fire({
            title: 'Архивировать пользователя?',
            text: "Вы хотите архивировать учетку пользоателя?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Да',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                console.log($(this).attr('data-id'));

                $.ajax({
                    url: '/users/' + id,
                    type: 'POST',
                    data: {
                        _method:"DELETE",
                        '_token' : $('meta[name="csrf-token"]').attr('content'),
                        'id' : id
                    },
                    success: function(result) {
                        console.log(result)
                        window.location.reload();
                    }
                });
            }
        })
    })

    $(".user_role_destroy").click(function () {
        id = $(this).attr('data-id');
        role_id = $(this).attr('data-role');

        Swal.fire({
            title: 'Архивировать пользователя?',
            text: "Вы хотите архивировать учетку пользоателя?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#3085d6',
            cancelButtonColor: '#d33',
            confirmButtonText: 'Да',
            cancelButtonText: 'Отмена'
        }).then((result) => {
            if (result.isConfirmed) {
                $.ajax({
                    url: '/users/' + id,
                    type: 'POST',
                    data: {
                        _method:"DELETE",
                        '_token' : $('meta[name="csrf-token"]').attr('content'),
                        'id' : id,
                        'role' : role_id
                    },
                    success: function(result) {
                        console.log(result)
                        window.location.reload();
                    }
                });
            }
        })
    })

  flatpickr("#commissioning_date", {
    dateFormat: "Y-m-d",
    allowInput: true,
    onOpen: function (selectedDates, dateStr, instance) {
      instance.setDate(instance.input.value, false);
    },
  });

  flatpickr("#uncommissioning_date", {
    dateFormat: "Y-m-d",
    allowInput: true,
    onOpen: function (selectedDates, dateStr, instance) {
      instance.setDate(instance.input.value, false);
    },
  });

  $(":input").inputmask();
  $("#phone").mask('+7(999)9999999');
  $("#legal_phone").mask('+7(999)9999999');
  $("#organization_bin").mask('961202400025');

  $('#smartwizard').smartWizard({
    selected: 0, // Initial selected step, 0 = first step
    theme: 'arrows', // theme for the wizard, related css need to include for other than default theme
    justified: true, // Nav menu justification. true/false
    darkMode:false, // Enable/disable Dark Mode if the theme supports. true/false
    autoAdjustHeight: false, // Automatically adjust content height
    cycleSteps: false, // Allows to cycle the navigation of steps
    backButtonSupport: true, // Enable the back button support
    enableURLhash: true, // Enable selection of the step based on url hash
    transition: {
        animation: 'none', // Effect on navigation, none/fade/slide-horizontal/slide-vertical/slide-swing
        speed: '400', // Transion animation speed
        easing:'' // Transition animation easing. Not supported without a jQuery easing plugin
    },
    toolbarSettings: {
        toolbarPosition: 'bottom', // none, top, bottom, both
        toolbarButtonPosition: 'right', // left, right, center
        showNextButton: true, // show/hide a Next button
        showPreviousButton: true, // show/hide a Previous button
        toolbarExtraButtons: [] // Extra buttons to show on toolbar, array of jQuery input/buttons elements
    },
    anchorSettings: {
        anchorClickable: true, // Enable/Disable anchor navigation
        enableAllAnchors: false, // Activates all anchors clickable all times
        markDoneStep: true, // Add done state on navigation
        markAllPreviousStepsAsDone: true, // When a step selected by url hash, all previous steps are marked done
        removeDoneStepOnNavigateBack: false, // While navigate back done step after active step will be cleared
        enableAnchorOnDoneStep: true // Enable/Disable the done steps navigation
    },
    keyboardSettings: {
        keyNavigation: true, // Enable/Disable keyboard navigation(left and right keys are used if enabled)
        keyLeft: [37], // Left key code
        keyRight: [39] // Right key code
    },
    lang: { // Language variables for button
        next: 'Next',
        previous: 'Previous'
    },
    disabledSteps: [], // Array Steps disabled
    errorSteps: [], // Highlight step with errors
    hiddenSteps: [] // Hidden steps
  });

  $( ".inventory-type-ip" ).change(function() {
    if ($(this).val() == "exist") {
      $(".inventory-new-ip").hide();
      $(".inventory-exist-ip").show();
    } else {
      $(".inventory-exist-ip").hide();
      $(".inventory-new-ip").show();
    }
  });

  $(document).on('click', '.inventory-hdd-remove', function(){
    $(this).closest('div').remove();
  });

  $('.inventory-hdd-add').on('click', function(){
    $( ".inventory-hdd-area" ).append( `
                                    <div>
                                        <input  class="" type="text" name="hdd_count[]"
                                               value="" id="txtLName" maxlength="2" size="2">
                                        x<input  class="" type="text" name="hdd_capacity[]" maxlength="4" size="4">
                                        <select name="hdd_size[]">
                                          <option value="MB">MB</option>
                                          <option value="GB">GB</option>
                                          <option value="TB">TB</option>
                                        </select>
                                        <select name="hdd_type[]">
                                          <option value="HDD">HDD</option>
                                          <option value="SSD">SSD</option>
                                          <option value="NVME">NVME</option>
                                          <option value="SAS">SAS</option>
                                        </select>
                                        <a class="fa fa-minus btn-color inventory-hdd-remove" href="javascript:void(0);"></a>
                                    </div>
    ` );
  });

  $('select[name="host"]').on('change', function(){
    value = $(this).val();
    if (value == "VM") {
      $('.inventory-host-step-host-2').hide();
      $('.inventory-host-step-host-3').hide();
      $('.inventory-host-step-vm-2').show();
      $('.inventory-host-step-vm-3').show();
    } else {
      $('.inventory-host-step-vm-2').hide();
      $('.inventory-host-step-vm-3').hide();
      $('.inventory-host-step-host-2').show();
      $('.inventory-host-step-host-3').show();
    }
  });

});
