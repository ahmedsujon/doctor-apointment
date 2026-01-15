// Recommended way, to include only the icons you need.
// import { initPasswordToggles } from "../shared/utils";

import { initPasswordToggles } from "../shared/utils.js";

$(document).ready(function () {
  //Password visiblity
  initPasswordToggles();
});

document.addEventListener("DOMContentLoaded", () => {
  //Lucide icons
  lucide.createIcons({
    icons: {
      Info: lucide.Info,
      Eye: lucide.Eye,
      EyeOff: lucide.EyeOff,
    },
  });
});
