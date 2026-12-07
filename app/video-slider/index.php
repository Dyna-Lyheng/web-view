<!DOCTYPE html>
<html lang="km">
<head>
  <meta charset="UTF-8" />
  <meta name="viewport" content="width=device-width, initial-scale=1.0" />
  <title>Video Tutorial</title>

  <script src="https://cdn.tailwindcss.com"></script>

  <style>
    body {
      margin: 0;
      font-family: Khmer, Arial, sans-serif;
      background: transparent;
    }

    .no-scrollbar::-webkit-scrollbar { display: none; }
    .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

    .snap-item {
      transition: transform 0.5s cubic-bezier(0.34, 1.56, 0.64, 1);
      flex-shrink: 0;
      width: 150px;
      height: 290px;
      cursor: pointer;
      scroll-snap-align: center;
      display: flex;
      flex-direction: column;
      align-items: center;
    }

    .snap-item.active { transform: scale(1.06); }
    .snap-item.inactive { transform: scale(0.9); }

    .snap-label {
      transition: transform 0.35s cubic-bezier(0.34, 1.56, 0.64, 1), font-size 0.25s ease;
      font-family: Khmer, sans-serif;
      line-height: 1.2;
    }

    .snap-item.active .snap-label {
      transform: scale(1.08);
      font-size: 15px;
      font-weight: 900;
    }

    .snap-item.inactive .snap-label {
      transform: scale(0.96);
      font-size: 13px;
    }

    @keyframes slideUp {
      from { transform: translateY(100%); }
      to { transform: translateY(0); }
    }

    .share-drawer {
      animation: slideUp 0.35s cubic-bezier(0.32, 0.72, 0, 1) forwards;
    }

    .z-8999 { z-index: 8999; }
    .z-9999 { z-index: 9999; }
  </style>
</head>

<body style="display:none;">
  <div class="min-h-screen bg-transparent">
    <div class="w-full rounded-2xl overflow-hidden">

      <!-- Header -->
      <div class="flex items-center mb-4 px-4 pt-4">
        <div class="flex relative px-13 py-2 items-center gap-1 bg-[#003299] pr-5 rounded-full">
          <div class="shrink-0 absolute -left-1 flex items-center justify-center">
            <img src="./assets/youtube and taobao.png" alt="Logo" class="h-12 w-12 object-contain" />
          </div>

          <span class="text-lg self-end font-extrabold text-white" style="font-family: Khmer, sans-serif;">
            វិដេអូបង្រៀន
          </span>
        </div>
      </div>

      <!-- Carousel -->
      <div
        id="videoScroll"
        class="no-scrollbar flex gap-2 overflow-x-auto touch-auto px-[calc(50%-88px)] py-3"
        style="scroll-snap-type: x mandatory; -webkit-overflow-scrolling: touch;"
      ></div>

      <!-- Steps -->
      <div class="px-3 py-2">
        <p class="text-[16px] font-bold text-gray-900 mb-2" style="font-family: Khmer, sans-serif;">
          <img src="./assets/glowing-incandescent-light-bulb-illustration 1.svg" alt="Lamp" class="inline-block w-4 h-4 mr-1" />
          ជំហាន
        </p>

        <div id="stepsBox"></div>
      </div>
    </div>
  </div>

  <!-- Fullscreen Modal -->
  <div
    id="fullscreenModal"
    class="fixed inset-0 z-50 bg-black hidden items-center justify-center"
  >
    <div id="modalInner" style="position: relative; width: 100vw; height: 100vh; background: #000;">
      <div style="position:absolute; inset:0; width:100%; height:100%; background:#000;">
        <iframe
          id="youtubeFrame"
          width="100%"
          height="100%"
          src=""
          title="YouTube video"
          frameborder="0"
          allow="autoplay; encrypted-media; picture-in-picture"
          allowfullscreen
        ></iframe>
      </div>

      <button
        type="button"
        id="closeBtn"
        class="absolute top-10 right-5 border border-white/35 rounded-full text-white bg-black/50 w-12 h-12 flex items-center justify-center cursor-pointer"
        aria-label="Back"
      >
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
          <path d="M18 6L6 18M6 6l12 12" stroke-linecap="round" stroke-linejoin="round"></path>
        </svg>
      </button>

      <!-- Share icon click area -->
      <button
        type="button"
        id="shareBtn"
        class="absolute bottom-2 left-0 z-8999 rounded-full text-white w-22 h-14 flex items-center justify-center cursor-pointer"
        aria-label="Share"
      ></button>

      <!-- Share drawer -->
      <div
        id="shareDrawer"
        class="fixed inset-0 z-9999 hidden items-end bg-black/40 backdrop-blur-[2px]"
      >
        <div class="share-drawer w-full bg-white rounded-t-3xl px-5 pt-3 pb-8 shadow-2xl">
          <div class="mx-auto mb-4 w-10 h-1 rounded-full bg-gray-300"></div>

          <div class="flex items-center gap-2 mb-4">
            <img src="./assets/Frame.svg" alt="Copy" class="w-5 h-5 object-contain" />
            <span class="text-lg text-gray-900">Share youtube link</span>
          </div>

          <div class="flex items-center gap-2 bg-[#D2E5FF33] rounded-xl px-4 py-2">
            <span id="shareLinkText" class="flex-1 text-sm text-gray-600 truncate"></span>

            <button
              type="button"
              id="copyBtn"
              class="shrink-0 bg-[#D2E5FF] hover:bg-[#b3bfef] text-[#000000] text-sm font-semibold px-4 py-3 rounded-lg transition-colors"
            >
              Copy link
            </button>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script>
    // ✅ CHANGED: fallback video data if AJAX empty/error
    const fallbackVideos = [
      // {
      //   id: 1,
      //   badge: "26:00",
      //   label: "1.របៀបបង្កើតគណនី",
      //   videoUrl: "https://www.youtube.com/shorts/CLbEPoByZfc",
      //   steps: "00:26-ចូលទៅកាន់កន្លែងបញ្ចូលអាសយដ្ឋាន 01:12-ចូលយក Address ក្នុង VTS App 01:58-បំពេញព័ត៌មាន",
      //   poster: "./assets/psd chor2.png",
      // },
      // {
      //   id: 2,
      //   badge: "02:22",
      //   label: "2.បំពេញអាសយដ្ឋាន",
      //   videoUrl: "https://www.youtube.com/shorts/CLbEPoByZfc",
      //   steps: "00:36-ដើម្បីធ្វើការទិញ 01:02-ចូលទៅកាន់ VTS App 02:38-ចុចលើទំនិញដែលចង់បានហូវ",
      //   poster: "./assets/psd chor2.png",
      // },
      // {
      //   id: 4,
      //   badge: "03:45",
      //   label: "4. របៀបដឹកជញ្ជូន",
      //   videoUrl: "https://www.youtube.com/shorts/CLbEPoByZfc",
      //   steps: "00:46-ដើម្បីដឹកជញ្ជូន 01:22-ចូលទៅកាន់ VTS App 02:58-ចុចលើទំនិញដែលចង់បានហូវ",
      //   poster: "./assets/image.png",
      // },
    ];

    // ✅ CHANGED: only one videos variable
    let videos = [];
    let activeIndex = 1;
    let fullscreenIndex = null;
    let isScrolling = false;
    let isProgrammaticScroll = false;
    let scrollStopTimer = null;
    let programmaticScrollTimer = null;
    let copiedTimer = null;

    const videoScroll = document.getElementById("videoScroll");
    const stepsBox = document.getElementById("stepsBox");
    const fullscreenModal = document.getElementById("fullscreenModal");
    const modalInner = document.getElementById("modalInner");
    const youtubeFrame = document.getElementById("youtubeFrame");
    const closeBtn = document.getElementById("closeBtn");
    const shareBtn = document.getElementById("shareBtn");
    const shareDrawer = document.getElementById("shareDrawer");
    const shareLinkText = document.getElementById("shareLinkText");
    const copyBtn = document.getElementById("copyBtn");

    // ✅ CHANGED: get iframe params
    const params = new URLSearchParams(window.location.search);
    const warehouse = params.get("warehouse") || "foshan";
    const way = params.get("way") || "land";
    const customer_code = params.get("customer_code") || "7022PR";
    const app = params.get("app") || "1688";

    // ✅ CHANGED: AJAX URL
    const API_URL = `https://app.khmini.com/app/videos/?warehouse=${encodeURIComponent(warehouse)}&way=${encodeURIComponent(way)}&customer_code=${encodeURIComponent(customer_code)}&app=${(app)}`;

    function normalizeYouTubeUrl(url) {
      try {
        const parsed = new URL(url);

        if (
          parsed.hostname.includes("youtube.com") &&
          parsed.pathname.startsWith("/shorts/")
        ) {
          const id = parsed.pathname.split("/").filter(Boolean)[1];

          if (id) {
            return `https://www.youtube.com/embed/${id}?autoplay=1&rel=0&modestbranding=1&playsinline=1`;
          }
        }

        if (parsed.hostname.includes("youtube.com") && parsed.searchParams.get("v")) {
          return `https://www.youtube.com/embed/${parsed.searchParams.get("v")}?autoplay=1&rel=0&modestbranding=1&playsinline=1`;
        }

        if (parsed.hostname.includes("youtu.be")) {
          const id = parsed.pathname.replace("/", "");

          if (id) {
            return `https://www.youtube.com/embed/${id}?autoplay=1&rel=0&modestbranding=1&playsinline=1`;
          }
        }

        return url;
      } catch {
        return url;
      }
    }

    function formatVideoData(list) {
      return list.map((v, index) => ({
        id: v.id || index + 1,
        badge: v.badge || v.duration || v.time || "00:00",
        label: v.label || v.title || v.video_title || `Video ${index + 1}`,
        videoUrl: v.videoUrl || v.video_url || v.url || "",
        steps: v.steps || v.description || "",
        poster: v.poster || v.image || v.thumbnail || "./assets/psd chor2.png",
      }));
    }
    async function loadVideos() {
      try {
        const res = await fetch(API_URL, {
          method: "GET",
          headers: {
            Accept: "application/json",
          },
        });

        const json = await res.json();

        let list = [];

        if (Array.isArray(json)) {
          list = json;
        } else if (Array.isArray(json.data)) {
          list = json.data;
        } else if (Array.isArray(json.videos)) {
          list = json.videos;
        }

        // ✅ CHANGED: if empty, keep empty and hide everything
        videos = list.length ? formatVideoData(list) : [];

      } catch (err) {
        console.error("Load videos error:", err);

        // ✅ CHANGED: error empty and hide everything
        videos = [];
      }

      activeIndex = videos.length > 1 ? 1 : 0;

      renderVideos();
      renderSteps();

      if (!videos.length) return;

      setTimeout(() => {
        const items = videoScroll.querySelectorAll(".snap-item");
        const target = items[activeIndex];

        if (target) {
          target.scrollIntoView({
            behavior: "auto",
            inline: "center",
            block: "nearest",
          });
        }
      }, 50);
    }
    function renderVideos() {
      videoScroll.innerHTML = "";

      // ✅ CHANGED: hide everything when no videos
      if (!videos.length) {
        hideAllVideo();
        stepsBox.innerHTML = "";
        return;
      }

      // ✅ CHANGED: show only when videos exist
      showAllVideo();

      videos.forEach((v, i) => {
        const item = document.createElement("div");
        item.className = `snap-item ${i === activeIndex ? "active" : "inactive"}`;

        item.innerHTML = `
          <div class="w-full h-full rounded-xl overflow-hidden relative bg-gradient-to-br from-orange-400 to-orange-600">
            <img src="${v.poster}" alt="${v.label}" class="w-full h-full object-cover" />
          

            <div class="absolute inset-0 flex items-center justify-center pointer-events-none">
              <button
                type="button"
                class="play-btn"
                data-index="${i}"
                aria-label="Play video"
                style="
                  background-color: transparent;
                  width: 70px;
                  height: 70px;
                  border-radius: 50%;
                  display: flex;
                  align-items: center;
                  justify-content: center;
                  border: none;
                  cursor: pointer;
                  pointer-events: auto;
                  padding: 20px;
                "
              >
                <div
                  style="
                    width: 44px;
                    height: 44px;
                    border-radius: 50%;
                    background: rgba(0,0,0,0.15);
                    backdrop-filter: blur(1px);
                    display: flex;
                    align-items: center;
                    justify-content: center;
                    border: none;
                    cursor: pointer;
                    pointer-events: auto;
                    padding: 20px;
                  "
                >
                  <div
                    style="
                      width: 0;
                      height: 0;
                      border-top: 9px solid transparent;
                      border-bottom: 9px solid transparent;
                      border-left: 16px solid white;
                      margin-left: 4px;
                      pointer-events: none;
                    "
                  ></div>
                </div>
              </button>
            </div>
          </div>

          <p class="snap-label text-center text-gray-700 font-bold mt-2">
            ${v.label}
          </p>
        `;

        item.addEventListener("click", () => {
          if (isScrolling) return;
          centerSlide(i);
        });

        videoScroll.appendChild(item);
      });

      document.querySelectorAll(".play-btn").forEach((btn) => {
        btn.addEventListener("click", (e) => {
          e.stopPropagation();

          if (isScrolling) return;

          const i = Number(btn.dataset.index);

          if (i !== activeIndex || isProgrammaticScroll) {
            centerSlide(i);
            return;
          }

          openFullscreen(i);
        });
      });
    }
    function renderSteps() {
      const activeVideo = videos[activeIndex] || videos[0];

      if (!activeVideo || !activeVideo.steps) {
        stepsBox.innerHTML = "";
        return;
      }

      const stepList = String(activeVideo.steps)
        .split(/(?=\d{2}:\d{2}-)/g)
        .map((x) => x.trim())
        .filter(Boolean);

      stepsBox.innerHTML = stepList.map((step) => {
        const [time, ...descParts] = step.split("-");
        const desc = descParts.join("-");

        return `
          <div class="text-[15px] leading-[1.45] text-[#0e1830] mb-2" style="font-family: Khmer, sans-serif;">
            <span>នាទី </span>
            <span class="text-[#1f6fe5] font-medium">${time || ""}</span>
            <span> - ${desc || ""}</span>
          </div>
        `;
      }).join("");
    }

    function updateActiveClasses() {
      const items = videoScroll.querySelectorAll(".snap-item");

      items.forEach((item, i) => {
        item.classList.toggle("active", i === activeIndex);
        item.classList.toggle("inactive", i !== activeIndex);
      });

      renderSteps();
    }

    function centerSlide(index) {
      activeIndex = index;
      updateActiveClasses();

      const items = videoScroll.querySelectorAll(".snap-item");
      const target = items[index];

      if (!target) return;

      isProgrammaticScroll = true;

      if (programmaticScrollTimer) {
        clearTimeout(programmaticScrollTimer);
      }

      target.scrollIntoView({
        behavior: "smooth",
        inline: "center",
        block: "nearest",
      });

      programmaticScrollTimer = setTimeout(() => {
        isProgrammaticScroll = false;
      }, 500);
    }

    function handleScroll() {
      if (isProgrammaticScroll) return;

      isScrolling = true;

      if (scrollStopTimer) {
        clearTimeout(scrollStopTimer);
      }

      scrollStopTimer = setTimeout(() => {
        isScrolling = false;
      }, 120);

      const center = videoScroll.scrollLeft + videoScroll.clientWidth / 2;
      let closest = 0;
      let minDist = Infinity;

      const items = videoScroll.querySelectorAll(".snap-item");

      items.forEach((item, i) => {
        const itemCenter = item.offsetLeft + item.offsetWidth / 2;
        const dist = Math.abs(center - itemCenter);

        if (dist < minDist) {
          minDist = dist;
          closest = i;
        }
      });

      if (closest !== activeIndex) {
        activeIndex = closest;
        updateActiveClasses();
      }
    }

    function openFullscreen(index) {
      fullscreenIndex = index;

      const video = videos[index];
      if (!video) return;

      youtubeFrame.src = normalizeYouTubeUrl(video.videoUrl);
      shareLinkText.textContent = video.videoUrl;
      copyBtn.textContent = "Copy link";

      fullscreenModal.classList.remove("hidden");
      fullscreenModal.classList.add("flex");

      document.body.style.overflow = "hidden";
    }

    function closeFullscreen() {
      fullscreenIndex = null;

      youtubeFrame.src = "";
      shareDrawer.classList.add("hidden");
      shareDrawer.classList.remove("flex");

      fullscreenModal.classList.add("hidden");
      fullscreenModal.classList.remove("flex");

      document.body.style.overflow = "";
      copyBtn.textContent = "Copy link";
    }

    function copyLink() {
      if (fullscreenIndex === null) return;

      const url = videos[fullscreenIndex]?.videoUrl || "";

      navigator.clipboard.writeText(url).then(() => {
        copyBtn.textContent = "Copied!";

        if (copiedTimer) clearTimeout(copiedTimer);

        copiedTimer = setTimeout(() => {
          copyBtn.textContent = "Copy link";
        }, 2000);
      }).catch(() => {});
    }

    videoScroll.addEventListener("scroll", handleScroll);

    fullscreenModal.addEventListener("click", closeFullscreen);

    modalInner.addEventListener("click", (e) => {
      e.stopPropagation();
    });

    closeBtn.addEventListener("click", closeFullscreen);

    shareBtn.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();

      shareDrawer.classList.remove("hidden");
      shareDrawer.classList.add("flex");

      if (fullscreenIndex !== null) {
        shareLinkText.textContent = videos[fullscreenIndex]?.videoUrl || "";
      }
    });

    shareDrawer.addEventListener("click", (e) => {
      e.preventDefault();
      e.stopPropagation();

      shareDrawer.classList.add("hidden");
      shareDrawer.classList.remove("flex");

      copyBtn.textContent = "Copy link";
    });

    shareDrawer.querySelector(".share-drawer").addEventListener("click", (e) => {
      e.stopPropagation();
    });

    shareLinkText.addEventListener("click", (e) => {
      e.stopPropagation();
      copyLink();
    });

    copyBtn.addEventListener("click", (e) => {
      e.stopPropagation();
      copyLink();
    });

    // ✅ CHANGED: load from AJAX first
    loadVideos();

    function hideAllVideo() {
      document.body.style.display = "none";
    }

    function showAllVideo() {
      document.body.style.display = "block";
    }
  </script>
</body>
</html>