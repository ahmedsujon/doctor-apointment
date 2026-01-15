// Password visibility toggles
export function initPasswordToggles() {
  if (!$("[data-password-toggle]")) return null;
  $("[data-password-toggle]").each(function () {
    const $toggleBtn = $(this);
    const $input = $toggleBtn
      .closest("div")
      .find("input[type='password'], input[type='text']");

    $toggleBtn.on("click", function () {
      const isHidden = $input.attr("type") === "password";
      $input.attr("type", isHidden ? "text" : "password");

      $toggleBtn.find("[data-lucide='eye']").toggleClass("hidden", !isHidden);
      $toggleBtn
        .find("[data-lucide='eye-off']")
        .toggleClass("hidden", isHidden);
    });
  });
}

//Sidebar toggle with localStorage
export function toggleSidebarDashboard() {
  const $body = $("body");
  const storageKey = "sidebar-active";

  // Apply saved state on page load
  if (localStorage.getItem(storageKey) === "true") {
    $body.addClass("sidebar-active");
  } else {
    $body.removeClass("sidebar-active");
  }

  // Click handler
  $("#sidebarToggleBtn, #sidebarOverlay").click(function (e) {
    e.preventDefault();
    $body.toggleClass("sidebar-active");

    // Save current state
    localStorage.setItem(storageKey, $body.hasClass("sidebar-active"));
  });
}

//Search shortcut
export function initSearchShortcut() {
  document.addEventListener("keydown", function (e) {
    // Check for Ctrl+K (Windows/Linux) or Cmd+K (Mac)
    if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === "k") {
      e.preventDefault(); // prevent browser search or other default action
      const input = document.getElementById("headerSearchInput");
      if (input) {
        input.focus();
        input.select(); // optional: select text if any
      }
    }
  });
}

//Nice select
export function initNiceSelect() {
  if ($(".niceSelect").length) {
    $(".niceSelect").niceSelect();

    // Function to update dropdown direction
    function updateDropdownDirection($dropdown) {
      const $list = $dropdown.find(".list");
      if ($list.length === 0) return;

      const dropdownOffset = $dropdown.offset();
      const dropdownHeight = $dropdown.outerHeight();
      const listHeight = $list.outerHeight();

      const windowScrollTop = $(window).scrollTop();
      const windowHeight = $(window).height();

      const spaceBelow =
        windowHeight - (dropdownOffset.top - windowScrollTop + dropdownHeight);
      const spaceAbove = dropdownOffset.top - windowScrollTop;

      if (spaceBelow < listHeight && spaceAbove > listHeight) {
        $dropdown.addClass("up");
      } else {
        $dropdown.removeClass("up");
      }
    }

    // Run once on page load for all dropdowns
    $(".niceSelect").each(function () {
      updateDropdownDirection($(this));
    });

    // Re-check when opening
    $(".niceSelect").on("click", function () {
      updateDropdownDirection($(this));
    });

    // Optional: re-check on resize or scroll
    $(window).on("resize scroll", function () {
      $(".niceSelect.open").each(function () {
        updateDropdownDirection($(this));
      });
    });
  }
}

// Tab functinoality
export function initTabs() {
  const $tabContainers = $("[data-tabs]");
  if (!$tabContainers.length) return; // performance check

  $tabContainers.each(function () {
    const $tabsWrapper = $(this);
    const $tabButtons = $tabsWrapper.find("[data-tab]");
    const $tabContents = $tabsWrapper.find("[data-tab-content]");

    // click handler
    $tabButtons.on("click", function () {
      const target = $(this).data("tab");

      // remove active from buttons
      $tabButtons.removeClass("active");
      $(this).addClass("active");

      // hide all contents safely
      $tabContents
        .stop(true, true)
        .slideUp(250)
        .removeClass("active")
        .addClass("hidden");

      // show target content safely
      const $targetContent = $tabContents.filter(
        `[data-tab-content='${target}']`
      );
      if ($targetContent.length) {
        $targetContent.stop(true, true).slideDown(250, function () {
          $(this).removeClass("hidden").addClass("active");
        });
      } else {
        console.warn(`No tab content found for: ${target}`);
      }
    });

    // ensure only active content is visible at start
    $tabContents.not(".active").hide();
  });
}

