$(document).ready(function () {
    const addnebutton = $("#addnewcity"),
          citydetails = $("#citydetailsmodal"),
          filtercountrylist = $("#filtercountry"),
          citycountrylist = $("#citydetailscountry"),
          filtercitynotifications=$("#filtercitynotifications"),
          citynamefield=$("#citydetailscityname"),
          savecitybutton=$("#savebtn"),
          citydetailnotification=$("#citydetailsnotifications"),
          cityid=$("#cityid"),

        //   global variables
        inputfield=$("input"),
        selectfield=$("select")

    // load countries from database
    getcountries(filtercountrylist, "all");
    getcountries(citycountrylist);

    inputfield.on("input", function(){
        citydetailnotification.html(" ")
    })

    selectfield.on("change", function(){
        inputfield.trigger("input")
    })

    // show modal
    addnebutton.on("click", function () {
        citydetails.modal("show");
    });

    function getcountries(obj, option = "choose") {
        $.getJSON("controllers/countryoperations.php", {
            getcountries: true
        })
        .done(function (data) {
            let result = "";

            if (option === "choose") {
                result += `<option value="">-- Choose --</option>`;
            } else if (option === "all") {
                result += `<option value="0">-- All --</option>`;
            }

            data.forEach(function (country) {
                result += `<option value="${country.id}">${country.countryname}</option>`;
            });

            $(obj).html(result);
        })
        .fail(function (xhr, status, error) {
            filtercitynotifications.html(`<div class="alert alert-danger">${response.responsetxt} </div>`)
            
        });
    }

    // save city
    savecitybutton.on("click", function(){

        const cityid=cityidfield.val(),
        countryid=cityidcountrylist.val(),
        cityname=citynamefield.val()

        // check for blank fields
        if(countryid==""){
            alert("please select country")
            citycountrylist.focus()
        }else if(cityname==""){
            alert("please provide city name")
            citynamefield.focus()
        }
        else{
            $.post(
                "controlers/cityoperations.php",
                {
                    savecity:true,
                    cityid:cityid,
                    cityname:cityname,
                    countryid:countryid
                },
                function(data){
                    if(isJSON(data)){
                        data.JSON.parse(data)
                        if(data.staus=="success"){
                            citydetailnotification.html(`<alert class="alert alert-success">The city was saved successfuly</alert>`)
                        }
                        else if(data.status=="exists"){
                            citydetailnotification.html(`<alert class="alert alert-info">The city name already exists</alert>`);
                            citynamefield.focus()

                        }else{
                            citydetailnotification.html(`<alert class="alert alert-danger">Sorry an error ocured</alert>`);
                        }
                        
                    }
                }
            )
        }
    })

    function isJSON(str){
        try{
            return(JSON.parse(str) && ||str);
        }catch(e){
            return false;
        }
    }
});
