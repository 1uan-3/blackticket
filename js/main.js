(() => {
  const initDragScroll = (track) => {
    let isDragging = false;
    let startX = 0;
    let startScroll = 0;
    let moved = false;
    const DRAG_THRESHOLD = 6;

    const onPointerDown = (event) => {
      if (event.pointerType === "mouse" && event.button !== 0) return;
      if (event.target.closest("a, button")) return;
      isDragging = true;
      startX = event.clientX;
      startScroll = track.scrollLeft;
      moved = false;
      track.classList.add("dragging");
      track.setPointerCapture?.(event.pointerId);
    };

    const onPointerMove = (event) => {
      if (!isDragging) return;
      const delta = startX - event.clientX;
      if (!moved && Math.abs(delta) > DRAG_THRESHOLD) {
        moved = true;
      }
      track.scrollLeft = startScroll + delta;
      if (moved) {
        event.preventDefault();
      }
    };

    const onPointerUp = (event) => {
      if (!isDragging) return;
      isDragging = false;
      track.classList.remove("dragging");
      if (track.hasPointerCapture?.(event.pointerId)) {
        track.releasePointerCapture(event.pointerId);
      }
      if (moved) {
        track.dataset.wasDragged = "true";
        setTimeout(() => {
          track.dataset.wasDragged = "false";
        }, 50);
      }
    };

    track.addEventListener("pointerdown", onPointerDown);
    track.addEventListener("pointermove", onPointerMove);
    track.addEventListener("pointerup", onPointerUp);
    track.addEventListener("pointercancel", onPointerUp);
    track.addEventListener("pointerleave", onPointerUp);

    track.addEventListener(
      "click",
      (e) => {
        if (track.dataset.wasDragged === "true") {
          e.preventDefault();
          e.stopPropagation();
          track.dataset.wasDragged = "false";
        }
      },
      true
    );
  };

  document.querySelectorAll(".drag-scroll").forEach(initDragScroll);

  // Điều hướng tới trang chi tiết khi bấm xem chi tiết hoặc chọn thẻ sự kiện
  const detailUrl = "event-detail.html";
  document.querySelectorAll(".hero-card .btn-accent").forEach((btn) => {
    const target = btn.getAttribute("href") || detailUrl;
    btn.addEventListener("click", (e) => {
      e.preventDefault();
      window.location.href = target;
    });
  });

  document.querySelectorAll(".event-card").forEach((card) => {
    card.style.cursor = "pointer";
    const target = card.getAttribute("data-target") || card.getAttribute("href") || detailUrl;
    const go = () => (window.location.href = target);
    card.addEventListener("click", (e) => {
      e.preventDefault();
      go();
    });
    card.addEventListener("keypress", (e) => {
      if (e.key === "Enter" || e.key === " ") {
        e.preventDefault();
        go();
      }
    });
  });

  // Bộ lọc và tìm kiếm vé trong giỏ hàng
  const ticketCards = Array.from(
    document.querySelectorAll(".ticket-card:not(.ticket-empty-state)")
  );
  if (ticketCards.length) {
    const filterButtons = Array.from(
      document.querySelectorAll("[data-filter-status]")
    );
    const searchInput = document.getElementById("ticketSearch");
    const emptyState = document.querySelector(".ticket-empty-state");

    const applyFilters = () => {
      const activeFilter =
        filterButtons.find((btn) => btn.classList.contains("active")) ??
        filterButtons[0];
      const status = activeFilter?.dataset.filterStatus || "all";
      const query = (searchInput?.value || "").trim().toLowerCase();
      let visibleCount = 0;

      ticketCards.forEach((card) => {
        const matchStatus = status === "all" || card.dataset.status === status;
        const title =
          card.dataset.title || card.textContent || card.innerText || "";
        const matchQuery = !query || title.toLowerCase().includes(query);
        const show = matchStatus && matchQuery;
        card.classList.toggle("d-none", !show);
        if (show) visibleCount += 1;
      });

      if (emptyState) {
        emptyState.classList.toggle("d-none", visibleCount > 0);
      }
    };

    filterButtons.forEach((btn) => {
      btn.addEventListener("click", () => {
        filterButtons.forEach((b) => b.classList.toggle("active", b === btn));
        applyFilters();
      });
    });

    searchInput?.addEventListener("input", applyFilters);
    applyFilters();
  }

  // Chọn vé và tính tổng trên trang chọn vé
  const ticketOptions = Array.from(document.querySelectorAll(".ticket-option"));
  if (ticketOptions.length) {
    const summaryList = document.querySelector("[data-summary-list]");
    const subtotalEl = document.getElementById("summarySubtotal");
    const feeEl = document.getElementById("summaryFee");
    const totalEl = document.getElementById("summaryTotal");
    const hiddenField = document.getElementById("ticketSelections");
    const SERVICE_FEE = 0.05;

    const formatCurrency = (value) =>
      `${value.toLocaleString("vi-VN", { maximumFractionDigits: 0 })}đ`;

    const updateSummary = () => {
      let subtotal = 0;
      const activeItems = [];

      ticketOptions.forEach((card) => {
        const price = Number(card.dataset.price || 0);
        const title = card.dataset.title || "";
        const id = card.dataset.id;
        const qty =
          Number(card.querySelector(".qty-value")?.textContent?.trim() || 0);
        if (qty > 0) {
          subtotal += price * qty;
          activeItems.push({ title, qty, price, id });
        }
      });

      if (summaryList) {
        summaryList.innerHTML = "";
        if (!activeItems.length) {
          summaryList.innerHTML =
            '<p class="text-muted small mb-0">Chưa chọn vé nào.</p>';
        } else {
          activeItems.forEach((item) => {
            const row = document.createElement("div");
            row.className = "summary-item";
            row.innerHTML = `<div class="summary-title">${item.qty} x ${
              item.title
            }</div><div class="text-white fw-semibold">${formatCurrency(
              item.price * item.qty
            )}</div>`;
            summaryList.appendChild(row);
          });
        }
      }

      const fee = Math.round(subtotal * SERVICE_FEE);
      const total = subtotal + fee;
      subtotalEl && (subtotalEl.textContent = formatCurrency(subtotal));
      feeEl && (feeEl.textContent = formatCurrency(fee));
      totalEl && (totalEl.textContent = formatCurrency(total));

      if (hiddenField) {
        hiddenField.value = JSON.stringify(activeItems);
      }
    };

    ticketOptions.forEach((card) => {
      const qtyEl = card.querySelector(".qty-value");
      const minusBtn = card.querySelector('[data-action="minus"]');
      const plusBtn = card.querySelector('[data-action="plus"]');
      const isSoldOut = card.classList.contains("sold-out");

      const getQty = () =>
        Number(qtyEl?.textContent?.trim() || 0) || 0;

      const setQty = (next) => {
        if (isSoldOut) return;
        const value = Math.max(0, next);
        if (qtyEl) qtyEl.textContent = value;
        if (minusBtn) minusBtn.disabled = value === 0;
        updateSummary();
      };

      minusBtn?.addEventListener("click", () => setQty(getQty() - 1));
      plusBtn?.addEventListener("click", () => setQty(getQty() + 1));

      if (isSoldOut) {
        if (minusBtn) minusBtn.disabled = true;
        if (plusBtn) plusBtn.disabled = true;
      } else {
        minusBtn && (minusBtn.disabled = getQty() === 0);
      }
    });

    updateSummary();
  }

  // Điều hướng nhanh tới trang tài khoản khi bấm avatar
  document.querySelectorAll(".avatar").forEach((avatar) => {
    avatar.addEventListener("click", () => {
      window.location.href = "user.html";
    });
  });
})();
