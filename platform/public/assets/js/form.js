var currentTab = 0; // Current tab is set to be the first tab (0)
showTab(currentTab); // Display the current tab

function urlParam(name){
  var results = new RegExp('[\?&]' + name + '=([^&#]*)').exec(window.location.href);
  if (results==null) {
     return null;
  }
  return decodeURI(results[1]) || 0;
}

function showTab(n) {
  // This function will display the specified tab of the form ...
  var x = document.getElementsByClassName("tab");
  x[n].style.display = "block";
  // ... and fix the Previous/Next buttons:
  if (n == 0) {
    document.getElementById("prevBtn");
  } else {
    document.getElementById("prevBtn");
  }
  if (n == (x.length - 1)) {
    document.getElementById("nextBtn").innerHTML = "Submit";
  } else {
    if (urlParam('lang') == "qaz") {
      document.getElementById("nextBtn").innerHTML = "Тіркелу";
    } else if (urlParam('lang') == "en") {
      document.getElementById("nextBtn").innerHTML = "Register";
    } else {
      //document.getElementById("nextBtn").innerHTML = "Перейти к оплате";
      document.getElementById("nextBtn").innerHTML = "Зарегистрироваться";
    }
  }
  // ... and run a function that displays the correct step indicator:
  fixStepIndicator(n)
}




function isEmail(email) {
  var expr = /^([\w-\.]+)@((\[[0-9]{1,3}\.[0-9]{1,3}\.[0-9]{1,3}\.)|(([\w-]+\.)+))([a-zA-Z]{2,4}|[0-9]{1,3})(\]?)$/;
  return expr.test(email);
}

function removeErrors() {
  $("#firstname").removeClass("error");
  $("#lastname").removeClass("error");
  $("#city").removeClass("error");
  $("#phone").removeClass("error");
  $("#email").removeClass("error");
  $("#company").removeClass("error");
}


$(".customer-type").on("click", function(){
  value = $(this).val();
  if (value == "legal") {
    $(".physical-form").hide();
    $(".online-form").hide();
    $(".legal-form").show();
    $(".ticket-price").text("25 000 〒")
    //$(".ticket-price").text("Sold out")
  } else if (value == "online") {
    $(".physical-form").hide();
    $(".legal-form").hide();
    $(".online-form").show();

    console.log(urlParam('lang'));
    if (urlParam('lang') == "qaz") {
      $(".ticket-price").text("Тегін")
    } else if (urlParam('lang') == "en") {
      $(".ticket-price").text("Free")
    } else {
      $(".ticket-price").text("Бесплатно")
    }
  }
  else {
    $(".online-form").hide();
    $(".legal-form").hide();
    $(".physical-form").show();
    $(".ticket-price").text("15 000 〒")
    //$(".ticket-price").text("Sold out");
  }
});

function validateFirstTab() {
  firstname = $("#firstname").val();
  lastname = $("#lastname").val();
  city = $("#city").val();
  phone = $("#phone").val();
  company = $("#company").val();
  position = $("#position").val();
  email = $("#email").val();
  city = $("#city").val();
  shirt_size = $("#shirt_size").val();

  removeErrors();

  validForm = true;

  if (firstname == "") {
    $("#firstname").addClass("error");
    validForm = false;
  }
  if (lastname == "") {
    $("#lastname").addClass("error");
    validForm = false;
  }
  if (city == "") {
    $("#city").addClass("error");
    validForm = false;
  }
  if (phone == "") {
    $("#phone").addClass("error");
    validForm = false;
  }
  if (email == "") {
    $("#email").addClass("error");
    validForm = false;
  } else {
    if (!isEmail(email)) {
      $("#email").addClass("error");
      validForm = false;
    }
  }
  if (company == "") {
    $("#company").addClass("error");
    validForm = false;
  }

  
  if (validForm) {
    $.post("/visitor",
      {
        firstname: firstname,
        lastname: lastname,
        city: city,
        phone: phone,
        company: company,
        position: position,
        email: email,
        city: city,
        shirt_size: shirt_size
      },
      function(data, status) {
        if (data.status == "success") {
          phone = $("#phone").val();
          email = $("#email").val();
          var data = {
            token: "",
            payment: {
              order: email,
              amount: "0",
              currency: "KZT",
              description: "Devopsdays",
              //            test: 1,  // testing mode
              options: {
                callbacks: {
                  result_url: "{{ env('APP_URL') }}/check-payment",
                  success_url: "{{ env('APP_URL') }}/check-payment",
                },
                custom_params: {},
                user: {
                  email: email,
                  phone: phone,
                },
              }
            },
            successCallback: function(payment) {
              //...
              console.log("success");
              nextPrev(1);
            },
            errorCallback: function(payment) {
              //...
              console.log("error");
              //nextPrev(0);
            }
          }


          var widget = new Checkout(data);
          widget.create();
          //nextPrev(1);
        } else {
          $("#email").addClass("error");
        }
      });
  }

}

function validateFirstOnlineTab() {
  firstname = $("#online_firstname").val();
  lastname = $("#online_lastname").val();
  city = $("#online_city").val();
  phone = $("#online_phone").val();
  company = $("#online_company").val();
  position = $("#online_position").val();
  email = $("#online_email").val();
  city = $("#online_city").val();

  removeErrors();

  validForm = true;

  if (firstname == "") {
    $("#online_firstname").addClass("error");
    validForm = false;
  }
  if (lastname == "") {

    $("#online_lastname").addClass("error");
    validForm = false;
  }
  if (phone == "") {

    $("#online_phone").addClass("error");
    validForm = false;
  }
  if (email == "") {

    $("#online_email").addClass("error");
    validForm = false;
  } else {
    if (!isEmail(email)) {

      $("#online_email").addClass("error");
      validForm = false;
    }
  }
  if (company == "") {

    $("#online_company").addClass("error");
    validForm = false;
  }

  if (validForm) {
    $.post("/visitor-online",
      {
        firstname: firstname,
        lastname: lastname,
        phone: phone,
        company: company,
        position: position,
        email: email,
        city: city,
      },
      function(data, status) {
        if (data.status == "success") {
          phone = $("#phone").val();
          email = $("#email").val();
          nextPrev(1);
        } else {
          $("#email").addClass("error");
        }
      });
  }

}

function validateFirstLegalTab() {
  legal_company_name = $("#legal_company_name").val();
  legal_adress = $("#legal_adress").val();
  legal_bin = $("#legal_bin").val();
  legal_iik = $("#legal_iik").val();
  legal_bank = $("#legal_bank").val();
  legal_bik = $("#legal_bik").val();
  legal_ticket_count = $("#legal_ticket_count").val();
  legal_email = $("#legal_email").val();
  legal_phone = $("#legal_phone").val();

  removeErrors();

  validForm = true;

  if (legal_company_name == "") {
    $("#legal_company_name").addClass("error");
    validForm = false;
  }
  if (legal_adress == "") {
    $("#legal_adress").addClass("error");
    validForm = false;
  }
  if (legal_bin == "") {
    $("#legal_bin").addClass("error");
    validForm = false;
  }
  if (legal_iik == "") {
    $("#legal_iik").addClass("error");
    validForm = false;
  }
  if (legal_email == "") {
    $("#legal_email").addClass("error");
    validForm = false;
  } else {
    if (!isEmail(legal_email)) {
      $("#legal_email").addClass("error");
      validForm = false;
    }
  }
  if (legal_bank == "") {
    $("#legal_bank").addClass("error");
    validForm = false;
  }

  if (legal_bik == "") {
    $("#legal_bik").addClass("error");
    validForm = false;
  }

  if (legal_ticket_count == "") {
    $("#legal_ticket_count").addClass("error");
    validForm = false;
  }

  if (legal_phone == "") {
    $("#legal_phone").addClass("error");
    validForm = false;
  }

  if (validForm) {

    legal_company_name = $("#legal_company_name").val();
    legal_adress = $("#legal_adress").val();
    legal_bin = $("#legal_bin").val();
    legal_iik = $("#legal_iik").val();
    legal_bank = $("#legal_bank").val();
    legal_bik = $("#legal_bik").val();
    legal_ticket_count = $("#legal_ticket_count").val();
    legal_email = $("#legal_email").val();
    legal_phone = $("#legal_phone").val();


    $.post("/visitor-legal",
      {
        legal_company_name: legal_company_name,
        legal_adress: legal_adress,
        legal_bin: legal_bin,
        legal_iik: legal_iik,
        legal_bank: legal_bank,
        legal_bik: legal_bik,
        legal_ticket_count: legal_ticket_count,
        legal_email: legal_email,
        legal_phone: legal_phone,
      },
      function(data, status) {
        if (data.status == "success") {
          $(".thanks_physic").hide();
          $(".thanks_legal").show();
          nextPrev(1);
        }
      });
  }

}

function nextPrev(n) {
  // This function will figure out which tab to display
  var x = document.getElementsByClassName("tab");
  // Exit the function if any field in the current tab is invalid:
  //if (n == 1 && !validateForm()) return false;
  // Hide the current tab:
  x[currentTab].style.display = "none";
  // Increase or decrease the current tab by 1:
  currentTab = currentTab + n;
  // if you have reached the end of the form... :
  if (currentTab >= x.length) {
    //...the form gets submitted:
    document.getElementById("regForm").submit();
    return false;
  }

  // Otherwise, display the correct tab:
  showTab(currentTab);
}

function validateForm() {
  // This function deals with validation of the form fields
  var x, y, i, valid = true;
  x = document.getElementsByClassName("tab");
  y = x[currentTab].getElementsByTagName("input");
  // A loop that checks every input field in the current tab:
  for (i = 0; i < y.length; i++) {
    // If a field is empty...
    if (y[i].value == "") {
      // add an "invalid" class to the field:
      y[i].className += " invalid";
      // and set the current valid status to false:
      valid = false;
    }
  }
  // If the valid status is true, mark the step as finished and valid:
  if (valid) {
    document.getElementsByClassName("step")[currentTab].className += " finish";
  }
  return valid; // return the valid status
}

function fixStepIndicator(n) {
  // This function removes the "active" class of all steps...
  var i, x = document.getElementsByClassName("step");
  for (i = 0; i < x.length; i++) {
    x[i].className = x[i].className.replace(" active", "");
  }
  //... and adds the "active" class to the current step:
  x[n].className += " active";
}
