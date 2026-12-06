(function ($) {
  "use strict";

  function toast(message, type) {
    var bg = type === "danger" ? "bg-danger" : type === "warning" ? "bg-warning text-dark" : "bg-primary";
    var html =
      '<div class="toast align-items-center text-white ' +
      bg +
      ' border-0 show mb-2" role="alert"><div class="d-flex"><div class="toast-body">' +
      message +
      '</div><button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div></div>';
    var $stack = $(".toast-stack");
    if (!$stack.length) {
      $stack = $('<div class="toast-stack"></div>').appendTo("body");
    }
    var $el = $(html).appendTo($stack);
    setTimeout(function () {
      $el.fadeOut(220, function () {
        $(this).remove();
      });
    }, 2800);
  }

  function applyFilter($table) {
    var query = String($table.data("query") || "").toLowerCase();
    var status = String($table.data("status") || "");
    $table.find("tbody tr.js-row").each(function () {
      var text = $(this).text().toLowerCase();
      var rowStatus = String($(this).data("status") || "");
      var match = (!query || text.indexOf(query) !== -1) && (!status || rowStatus === status);
      $(this).toggleClass("js-match", match);
    });
    $table.data("page", 1);
    renderPage($table);
  }

  function renderPage($table) {
    var size = parseInt($table.data("page-size"), 10) || 8;
    var page = parseInt($table.data("page"), 10) || 1;
    var $matches = $table.find("tbody tr.js-row.js-match");
    var total = $matches.length;
    var pages = Math.max(1, Math.ceil(total / size));
    if (page > pages) page = pages;
    $table.data("page", page);

    $table.find("tbody tr.js-row").hide();
    $matches.each(function (index) {
      if (index >= (page - 1) * size && index < page * size) {
        $(this).show();
      }
    });

    var $empty = $table.closest(".js-table-card").find(".js-empty");
    if (total === 0) {
      $empty.removeClass("d-none");
      $table.closest(".table-wrap").addClass("d-none");
    } else {
      $empty.addClass("d-none");
      $table.closest(".table-wrap").removeClass("d-none");
    }

    var $pager = $table.closest(".js-table-card").find(".js-pagination");
    if (!$pager.length) return;
    var html = "";
    html += '<li class="page-item ' + (page === 1 ? "disabled" : "") + '"><a class="page-link" href="#" data-page="' + (page - 1) + '">Prev</a></li>';
    for (var i = 1; i <= pages; i++) {
      html += '<li class="page-item ' + (i === page ? "active" : "") + '"><a class="page-link" href="#" data-page="' + i + '">' + i + "</a></li>";
    }
    html += '<li class="page-item ' + (page === pages ? "disabled" : "") + '"><a class="page-link" href="#" data-page="' + (page + 1) + '">Next</a></li>';
    $pager.html(html);
    $table.closest(".js-table-card").find(".js-page-info").text(total ? "Showing " + Math.min(size, total) + " of " + total + " results" : "No results");
  }

  $(document).on("click", "#menuBtn", function () {
    $(".sidebar").toggleClass("show");
    $(".overlay").toggleClass("show");
  });

  $(document).on("click", ".overlay", function () {
    $(".sidebar").removeClass("show");
    $(".overlay").removeClass("show");
  });

  $(document).on("input", ".js-search", function () {
    var target = $(this).data("target");
    var $table = $(target);
    $table.data("query", $(this).val());
    applyFilter($table);
  });

  $(document).on("change", ".js-filter", function () {
    var $table = $($(this).data("target"));
    $table.data("status", $(this).val());
    applyFilter($table);
  });

  $(document).on("click", ".js-pagination .page-link", function (e) {
    e.preventDefault();
    var $card = $(this).closest(".js-table-card");
    var $table = $card.find(".js-table");
    $table.data("page", parseInt($(this).data("page"), 10));
    renderPage($table);
  });

  $(document).on("click", "[data-view]", function () {
    var payload = $(this).data("view");
    var $modal = $("#viewModal");
    $modal.find(".js-view-title").text(payload.title || "Details");
    $modal.find(".js-view-body").html(payload.html || "");
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  $(document).on("click", "[data-edit]", function () {
    var payload = $(this).data("edit");
    var $modal = $("#editModal");
    $modal.find("[name]").each(function () {
      var name = $(this).attr("name");
      if (payload[name] !== undefined) $(this).val(payload[name]);
    });
    bootstrap.Modal.getOrCreateInstance($modal[0]).show();
  });

  $(document).on("click", "[data-delete-row]", function () {
    $("#confirmDelete").data("row", $(this).closest("tr"));
    bootstrap.Modal.getOrCreateInstance(document.getElementById("deleteModal")).show();
  });

  $(document).on("click", "#confirmDelete", function () {
    var $row = $(this).data("row");
    if ($row && $row.length) {
      var $table = $row.closest("table");
      $row.fadeOut(180, function () {
        $(this).remove();
        applyFilter($table);
      });
      toast("Record removed from this view.");
    }
    bootstrap.Modal.getInstance(document.getElementById("deleteModal")).hide();
  });

  $(document).on("submit", "#editForm", function (e) {
    e.preventDefault();
    if (!this.checkValidity()) {
      $(this).addClass("was-validated");
      return;
    }
    bootstrap.Modal.getInstance(document.getElementById("editModal")).hide();
    toast("Changes saved in this session.");
  });

  $(document).on("submit", ".js-validate", function (e) {
    var $form = $(this);
    var $pass = $form.find("#userPassword");
    var $confirm = $form.find("#userPassword2");
    if ($pass.length && $confirm.length && $pass.val() !== $confirm.val()) {
      $confirm[0].setCustomValidity("Mismatch");
    } else if ($confirm.length) {
      $confirm[0].setCustomValidity("");
    }
    if (!this.checkValidity()) {
      e.preventDefault();
      e.stopPropagation();
      toast("Please correct the highlighted fields.", "danger");
    } else {
      e.preventDefault();
      bootstrap.Modal.getOrCreateInstance(document.getElementById("successModal")).show();
    }
    $(this).addClass("was-validated");
  });

  $(document).on("submit", "#loginForm", function (e) {
    e.preventDefault();
    var email = $("#loginEmail").val();
    var password = $("#loginPassword").val();
    var valid = true;
    $("#loginEmail, #loginPassword").removeClass("is-invalid");
    if (!/^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(email)) {
      $("#loginEmail").addClass("is-invalid");
      valid = false;
    }
    if (!password || password.length < 6) {
      $("#loginPassword").addClass("is-invalid");
      valid = false;
    }
    if (!valid) return;
    window.location.href = "index.html";
  });

  $(document).on("change", "#productImage", function () {
    var file = this.files && this.files[0];
    if (!file) return;
    var url = URL.createObjectURL(file);
    $("#imagePreview").html('<img src="' + url + '" alt="Preview">');
  });

  $(document).on("click", ".js-thread", function () {
    $(".js-thread").removeClass("active");
    $(this).addClass("active").removeClass("unread");
    $(this).find(".badge-unread").remove();
    $("#messageSubject").text($(this).data("subject"));
    $("#messageFrom").text($(this).data("from"));
    $("#messageMeta").text($(this).data("meta"));
    $("#messageText").text($(this).data("body"));
    $("#messageEmpty").addClass("d-none");
    $("#messageDetail").removeClass("d-none");
  });

  $(document).on("click", "#replyBtn", function () {
    var text = $.trim($("#replyBox").val());
    if (!text) {
      $("#replyBox").addClass("is-invalid");
      return;
    }
    $("#replyBox").removeClass("is-invalid").val("");
    toast("Reply queued in this demo.");
  });

  $(".js-table").each(function () {
    $(this).find("tbody tr.js-row").addClass("js-match");
    $(this).data("page", 1);
    renderPage($(this));
  });
})(jQuery);
