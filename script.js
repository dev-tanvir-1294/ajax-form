jQuery(document).ready(function ($) {
  // Use 'jQuery' instead of '$' at the top to avoid conflicts, then pass '$' in
  const ajaxUrl = ajax_form_obj.ajax_url;
  const nonce = ajax_form_obj.nonce;

  $("#contactForm").on("submit", function (e) {
    e.preventDefault();
    let id = $("#contactId").val();
    let formData = $(this).serialize();

    // Add action and security to the serialized data
    formData += "&action=ajax_form_save&security=" + nonce;

    $.ajax({
      url: ajaxUrl,
      type: "POST",
      data: formData,
      success: function (response) {
        if (response === "success") {
          $("#status")
            .text("Operation successful!")
            .css("color", "#4ade80")
            .show();
          $("#contactForm")[0].reset();
          $("#contactId").val("");
          $("#formTitle").text("Connect with Us");
          fetchData();
        } else {
          $("#status").text(response).css("color", "#ef4444").show();
        }
      },
    });
  });

  function fetchData(search = "") {
    $("#dataContainer").addClass("active");
    $.ajax({
      url: ajaxUrl,
      type: "GET",
      data: {
        action: "ajax_form_fetch",
        security: nonce,
        search: search,
      },
      success: function (data) {
        $("#dataList").html(data);
      },
    });
  }

  $("#searchInput").on("input", function () {
    fetchData($(this).val());
  });

  $(document).on("click", ".delete-btn", function () {
    if (confirm("Are you sure?")) {
      $.ajax({
        url: ajaxUrl,
        type: "POST",
        data: {
          action: "ajax_form_delete",
          security: nonce,
          id: $(this).data("id"),
        },
        success: function (response) {
          if (response === "success") {
            fetchData();
          } else {
            alert(response);
          }
        },
      });
    }
  });

  $(document).on("click", ".edit-btn", function () {
    $("#contactId").val($(this).data("id"));
    $("#name").val($(this).data("name"));
    $("#email").val($(this).data("email"));
    $("#age").val($(this).data("age"));
    $("#formTitle").text("Edit Submission");
    window.scrollTo(0, 0);
  });

  $("#showDataBtn").click(fetchData);
  $("#closeDataBtn").click(() => $("#dataContainer").removeClass("active"));
});
