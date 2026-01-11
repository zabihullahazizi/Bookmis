$(document).ready(function(){

    // Alert Hide
    setTimeout(function(){
        $(".toast").hide(2000); // آرام محو می‌شود
    }, 2000);
    setTimeout(() => {
    $(".alert").animate(
        {
            opacity: 0,
            height: 0,
            marginTop: 0,
            marginBottom: 0,
            paddingTop: 0,
            paddingBottom: 0
        },
        1200,
        function () {
            $(this).remove();
        }
    );
}, 2500);

    // DataTable Javascrpt
	new DataTable('#myTable');
    // Jalali Datepicker
    jalaliDatepicker.startWatch();

    // Select2
    $("#receiver_administration_id").select2();
    $("#receiver_administration_id").select2({
        dropdownParent: $("#offcanvasWithBothOptionsLabel")
    });
    $("#receiver_department_id").select2();
    $("#receiver_department_id").select2({
        dropdownParent: $("#offcanvasWithBothOptionsLabel")
    });

    // َAdinistration 
    $(document).on("click", "#administration_button_id", function(){
        var administration_name = $(".select2-search__field").val();
        if(administration_name !== "") {
            $.ajax({
                url: "administration_process.php?action=insertData",
                method: "POST",
                data: {administration_name: administration_name},
                success: function(response) {
                    var response = JSON.parse(response);
                   if(response.statuCode === 200) {
                        fetch_all_administrations();
                        $("#successToast").toast("show");
                        $("#successMsg").html(response.message);
                        $(".select2-search__field").val("");
                   }else {
                    fetch_all_administrations();
                    $(".select2-search__field").val("");
                    $("#errorToast").toast("show");
                    $("#errorMsg").html(response.message);
                   }
                }
            });
        }
    });
    fetch_all_administrations();
    // fetch all administration function
    function fetch_all_administrations() {
        
        $.ajax({
            url: "administration_process.php?action=fetchData",
            method: "POST",
            dataType: "json",
            success: function(response) {
                var data = response.data;
                $("#receiver_administration_id").empty();
                $("#receiver_administration_id").append("<option value='' selected disabled>لطفاً اداره ارسال کننده سند را انتخاب کنید!</option>");
                data.forEach(function(item) {
                    $("#receiver_administration_id").append(
                        $("<option>", {
                            value: item.administration_id,
                            text: item.administration_name
                        })
                    );
                })

            }
        });
    }
    // List all departments when selected administration
    $("#receiver_administration_id").on("change", function () {

        var receiver_administration_id = $(this).val();

        if (receiver_administration_id) {

            $.ajax({
                url: "administration_process.php?action=fetchDepartmentsbyAdministration",
                method: "POST",
                dataType: "json",
                data: {
                    receiver_administration_id: receiver_administration_id
                },
                success: function (response) {

                    let options = '<option value="">ریاست را انتخاب کنید</option>';

                    if (response.status && response.data.length > 0) {
                        $.each(response.data, function (index, department) {
                            options += `<option value="${department.id}">${department.name}</option>`;
                        });

                        $("#receiver_department_id")
                            .html(options)
                            .prop("disabled", false);
                    } else {
                        $("#receiver_department_id")
                            .html('<option selected disabled>ریاستی یافت نشد</option>')
                            .prop("disabled", false);
                    }
                },
                error: function () {
                    $("#receiver_department_id")
                        .html("<option>خطا در بارگذاری ریاست‌ها!</option>")
                        .prop("disabled", true);
                }
            });

        } else {
            $("#receiver_department_id")
                .html("<option value='' selected>لطفاً اداره را انتخاب کنید</option>")
                .prop("disabled", true);
        }
    });

    // Show and Hide position, department_name and administration_name
    $("input[name='is_employee']").click(function(){
        if($("#employee_yes").is(":checked")){
            $("#r1, #r2").fadeIn();
        }else if($("#employee_no").is(":checked")){
            $("#r1, #r2").fadeOut();
        }
    });

    // Password and Confirm Password comperation
    $("#user_add").on("click", function(event){
        var password = $("#password").val();
        var confirm_password = $("#confirm_password").val();
        if(password != confirm_password){
            alert("پسورد و تکرار آن مشابه نمی باشد!");
            event.preventDefault();
        }  
    });
    // Password Change comperation
    $("#password_change").on("click", function(event){
        var password = $("#password").val();
        var confirm_password = $("#confirm_password").val();
        if(password != confirm_password){
            alert("پسورد و تکرار آن مشابه نمی باشد!");
            event.preventDefault();
        }
    });

    // list all district when selecting province
    $("#province_id").on("change", function(event){
        var province_id = $("#province_id").val();
        if(province_id){
            $.ajax({
                url    : "districts_selection_by_selecting_province.php",
                method : "POST",
                data   : {
                    province_id: province_id
                },
                success  : function(response){
                    $("#district_id").html(response).prop("disabled", false);
                },
                error: function(){
                    $("#district_id").html("<option>خطا در بارگذاری ولسوالی ها!</option>").prop("disabled", true);
                }
    
            });
        }else{
            $("#district_id").html("<option value='' disabled selected>لطفاً ولسوالی مورد نظر را انتخاب نمائید!</option>").prop("disabled", true);
        }
    });
    
}); // jQuery end of line


// JavaScript
(() => {
  'use strict'
  const forms = document.querySelectorAll('.needs-validation')

  Array.from(forms).forEach(form => {
    form.addEventListener('submit', event => {
      if (!form.checkValidity()) {
        event.preventDefault()
        event.stopPropagation()
      }

      form.classList.add('was-validated')
    }, false)
  })
})()

// Dashboard JS
document.addEventListener('DOMContentLoaded', function() {
    // Mobile Menu Toggle
    const menuToggle = document.getElementById('menuToggle');
    const sidebarWrapper = document.getElementById('sidebarWrapper');
    const sidebarOverlay = document.getElementById('sidebarOverlay');
    
    menuToggle.addEventListener('click', function() {
        sidebarWrapper.classList.toggle('active');
        sidebarOverlay.classList.toggle('active');
    });
    
    sidebarOverlay.addEventListener('click', function() {
        sidebarWrapper.classList.remove('active');
        sidebarOverlay.classList.remove('active');
    });
    
    // Submenu Toggle Functionality
    function setupSubmenus() {
        const menuLinks = document.querySelectorAll('.menu-link[data-toggle="submenu"]');
        
        menuLinks.forEach(link => {
            link.addEventListener('click', function(e) {
                e.preventDefault();
                
                const submenuId = this.getAttribute('href');
                const submenu = document.querySelector(submenuId);
                const arrow = this.querySelector('.menu-arrow i');
                
                // Close all other submenus
                document.querySelectorAll('.submenu.show').forEach(openSubmenu => {
                    if (openSubmenu !== submenu) {
                        openSubmenu.classList.remove('show');
                        const otherArrow = openSubmenu.previousElementSibling.querySelector('.menu-arrow i');
                        if (otherArrow) otherArrow.classList.remove('rotated');
                    }
                });
                
                // Toggle current submenu
                submenu.classList.toggle('show');
                arrow.classList.toggle('rotated');
            });
        });
    }
    
    // Menu item click handler
    function setupMenuClicks() {
        document.querySelectorAll('.menu-link, .submenu-link').forEach(item => {
            item.addEventListener('click', function(e) {
                // If it's a submenu toggle, don't prevent default
                if (this.hasAttribute('data-toggle') && this.getAttribute('data-toggle') === 'submenu') {
                    return;
                }
                
                e.preventDefault();
                
                // Remove active class from all menu items
                document.querySelectorAll('.menu-link, .submenu-link').forEach(link => {
                    link.classList.remove('active');
                });
                
                // Add active class to clicked item
                this.classList.add('active');
                
                // If it's a submenu link, also activate its parent menu
                if (this.classList.contains('submenu-link')) {
                    const parentMenu = this.closest('.menu-item').querySelector('.menu-link');
                    if (parentMenu) {
                        parentMenu.classList.add('active');
                    }
                }
                
                // Close sidebar on mobile
                if (window.innerWidth < 992) {
                    sidebarWrapper.classList.remove('active');
                    sidebarOverlay.classList.remove('active');
                }
            });
        });
    
    // Initialize submenus and menu clicks
    setupSubmenus();
    }
});

// Tab functionality with dynamic content loading
document.addEventListener('DOMContentLoaded', function() {
    const tabs = document.querySelectorAll('#managementTabs .nav-link');
    
    tabs.forEach(tab => {
        tab.addEventListener('click', function(e) {
            // Remove active class from all tabs
            tabs.forEach(t => t.classList.remove('active'));
            
            // Add active class to clicked tab
            this.classList.add('active');
            
            // Optional: Store active tab in localStorage
            localStorage.setItem('activeTab', this.id);
        });
    });
    
    // Restore active tab from localStorage
    const activeTabId = localStorage.getItem('activeTab');
    if (activeTabId) {
        const activeTab = document.getElementById(activeTabId);
        if (activeTab) {
            activeTab.click();
        }
    }
    
    // Search functionality
    const searchInput = document.querySelector('.search-box input');
    const searchButton = document.querySelector('.search-box button');
    
    searchButton.addEventListener('click', function() {
        performSearch(searchInput.value);
    });
    
    searchInput.addEventListener('keypress', function(e) {
        if (e.key === 'Enter') {
            performSearch(this.value);
        }
    });
    
    function performSearch(query) {
        if (query.trim() !== '') {
            // You can implement AJAX search here
            console.log('Searching for:', query);
            // Example: window.location.href = `search.php?q=${encodeURIComponent(query)}`;
        }
    }
});
$(".hijri-date-input").hijriDatePicker();

// Hijri Datepicker Initialization
$(".hijri-date-input").hijriDatePicker({

  // timezone
  timeZone: 'Etc/UTC',

  // Date format. See moment.js docs for valid formats.
  format: 'DD-MM-YYYY',
  hijriFormat: 'iYYYY-iMM-iDD',
  hijriDayViewHeaderFormat: 'iMMMM iYYYY',

  // Changes the heading of the datepicker when in "days" view.
  dayViewHeaderFormat: 'MMMM YYYY',

  // Allows for several input formats to be valid. 
  extraFormats: false,

  // Number of minutes the up/down arrow's will move the minutes value in the time picker
  stepping: 1,

  // Prevents date/time selections before this date
  minDate: '1950-01-01',

  // Prevents date/time selections after this date
  maxDate: '2070-01-01',

  // On show, will set the picker to the current date/time
  useCurrent: true,

  // Using a Bootstraps collapse to switch between date/time pickers.
  collapse: true,

  // See moment.js for valid locales.
  locale: 'ar-SA',

  // Sets the picker default date/time. 
  defaultDate: false,

  // Disables selection of dates in the array, e.g. holidays
  disabledDates: false,

  // Disables selection of dates NOT in the array, e.g. holidays
  enabledDates: true,

  // Change the default icons for the pickers functions.
  icons: {
    time: 'fa fa-clock text-primary',
    date: 'glyphicon glyphicon-calendar',
    up: 'fa fa-chevron-up text-primary',
    down: 'fa fa-chevron-down text-primary',
    previous: '<<',
    next: '>>',
    today: 'اليوم',
    clear: 'مسح',
    close: 'اغلاق'
  },

  // custom tooltip text
  tooltips: {
    today: 'Go to today',
    clear: 'Clear selection',
    close: 'Close the picker',
    selectMonth: 'Select Month',
    prevMonth: 'Previous Month',
    nextMonth: 'Next Month',
    selectYear: 'Select Year',
    prevYear: 'Previous Year',
    nextYear: 'Next Year',
    selectDecade: 'Select Decade',
    prevDecade: 'Previous Decade',
    nextDecade: 'Next Decade',
    prevCentury: 'Previous Century',
    nextCentury: 'Next Century',
    pickHour: 'Pick Hour',
    incrementHour: 'Increment Hour',
    decrementHour: 'Decrement Hour',
    pickMinute: 'Pick Minute',
    incrementMinute: 'Increment Minute',
    decrementMinute: 'Decrement Minute',
    pickSecond: 'Pick Second',
    incrementSecond: 'Increment Second',
    decrementSecond: 'Decrement Second',
    togglePeriod: 'Toggle Period',
    selectTime: 'Select Time'
  },

  // Defines if moment should use scrict date parsing when considering a date to be valid
  useStrict: false,

  // Shows the picker side by side when using the time and date together
  sideBySide: false,

  // Disables the section of days of the week, e.g. weekends.
  daysOfWeekDisabled: [],

  // Shows the week of the year to the left of first day of the week
  calendarWeeks: false,

  // The default view to display when the picker is shown
  // Accepts: 'years','months','days'
  viewMode: 'days',

  // Changes the placement of the icon toolbar
  toolbarPlacement: 'default',

  // Show the "Today" button in the icon toolbar
  showTodayButton: true,

  // Show the "Clear" button in the icon toolbar
  showClear: true,

  // Show the "Close" button in the icon toolbar
  showClose: true,

  // On picker show, places the widget at the identifier (string) or jQuery object if the element has css position: 'relative'
  widgetPositioning: {
    horizontal: 'auto',
    vertical: 'auto'
  },

  // On picker show, places the widget at the identifier (string) or jQuery object **if** the element has css `position: 'relative'`
  widgetParent: null,

  // Allow date picker show event to fire even when the associated input element has the `readonly="readonly"`property.
  ignoreReadonly: false,

  // Will cause the date picker to stay open after selecting a date if no time components are being used
  keepOpen: true,

  // If `false`, the textbox will not be given focus when the picker is shown.
  focusOnShow: true,

  // Will display the picker inline without the need of a input field. This will also hide borders and shadows.
  inline: false,

  // Will cause the date picker to **not** revert or overwrite invalid dates.
  keepInvalid: false,

  // CSS selector
  datepickerInput: '.datepickerinput',

  // shows switcher
  showSwitcher: true,

  // Debug mode
  debug: false,

  // If `true`, the picker will show on textbox focus and icon click when used in a button group.
  allowInputToggle: true,

  // Must be in 24 hour format. Will allow or disallow hour selections (much like `disabledTimeIntervals`) but will affect all days.
  disabledTimeIntervals: false,

  // Disable/enable hours
  disabledHours: false,
  enabledHours: false,

  // This will change the `viewDate` without changing or setting the selected date.
  viewDate: false,

  // Use hijri date
  hijri: true,

  // Enable/disable RTL mode
  isRTL: true

});
