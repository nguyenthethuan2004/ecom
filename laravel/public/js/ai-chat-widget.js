(function () {
  const STYLE_ID = "ai-chat-widget-style";
  const STORAGE_KEY = "ai_chat_widget_messages_v1";
  const STORAGE_CONVERSATION_KEY = "ai_chat_widget_conversation_id_v1";
  const STORAGE_GUEST_TOKEN_KEY = "ai_chat_widget_guest_token_v1";
  const DEFAULT_MAX_MESSAGES = 40;
  function injectStyles() {
    if (document.getElementById(STYLE_ID)) return;
    const style = document.createElement("style");
    style.id = STYLE_ID;
    style.textContent = `
      .aiw-btn{position:fixed;right:16px;bottom:16px;width:56px;height:56px;box-sizing:border-box;margin:0;padding:0;border:none;border-radius:999px;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;cursor:pointer;box-shadow:0 10px 30px rgba(0,0,0,.2);z-index:9998;display:flex;align-items:center;justify-content:center;line-height:0}
      .aiw-btn svg{display:block;flex-shrink:0}
      .aiw-panel{position:fixed;right:16px;bottom:84px;width:min(380px,calc(100vw - 24px));height:min(620px,70vh);min-height:0;max-height:min(620px,85vh);background:#fff;border:1px solid #e2e8f0;border-radius:18px;display:flex;flex-direction:column;box-shadow:0 24px 50px rgba(15,23,42,.18);z-index:9999;overflow:hidden;isolation:isolate}
      .aiw-hidden{display:none!important}
      .aiw-header{display:flex;justify-content:space-between;align-items:center;gap:12px;padding:14px 16px;border-bottom:1px solid #e2e8f0;background:linear-gradient(180deg,#fff 0%,#f8fafc 100%)}
      .aiw-title{font:600 15px/1.25 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;color:#0f172a;letter-spacing:-.01em}
      .aiw-actions{display:flex;align-items:center;gap:8px;flex-shrink:0}
      .aiw-action-btn{border:1px solid #e2e8f0;background:#fff;color:#475569;font:600 12px/1 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;padding:7px 12px;border-radius:9px;cursor:pointer;transition:background .15s,border-color .15s,color .15s,box-shadow .15s}
      .aiw-action-btn:hover{background:#f1f5f9;border-color:#cbd5e1;color:#0f172a;box-shadow:0 1px 2px rgba(15,23,42,.06)}
      .aiw-action-btn--clear{color:#b45309;border-color:#fde68a;background:#fffbeb}
      .aiw-action-btn--clear:hover{background:#fef3c7;border-color:#fcd34d;color:#92400e}
      .aiw-messages{flex:1;min-height:0;overflow-y:auto;scroll-behavior:smooth;padding:16px;background:#f1f5f9;display:flex;flex-direction:column;gap:12px;align-items:stretch;scrollbar-width:none;-ms-overflow-style:none}
      .aiw-messages::-webkit-scrollbar{display:none;width:0;height:0}
      .aiw-msg{max-width:88%;padding:11px 14px;border-radius:14px;font:400 14px/1.55 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;white-space:pre-wrap;word-wrap:break-word;box-shadow:0 1px 2px rgba(15,23,42,.05)}
      .aiw-user{align-self:flex-end;background:linear-gradient(135deg,#2563eb,#4f46e5);color:#fff;border:none;box-shadow:0 2px 10px rgba(37,99,235,.22)}
      .aiw-bot{align-self:flex-start;background:#fff;color:#0f172a;border:1px solid #e2e8f0}
      .aiw-typing{display:inline-flex;gap:4px}
      .aiw-dot{width:6px;height:6px;border-radius:999px;background:#64748b;animation:aiw-bounce 1.2s infinite}
      .aiw-dot:nth-child(2){animation-delay:.15s}.aiw-dot:nth-child(3){animation-delay:.3s}
      @keyframes aiw-bounce{0%,80%,100%{opacity:.2;transform:translateY(0)}40%{opacity:1;transform:translateY(-4px)}}
      .aiw-error{margin:0 16px 10px;color:#b91c1c;background:#fee2e2;border:1px solid #fecaca;border-radius:10px;padding:10px 12px;font:500 13px/1.45 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;flex-shrink:0}
      .aiw-input-wrap{border-top:1px solid #e2e8f0;padding:12px 14px 14px;background:#f8fafc;flex-shrink:0}
      .aiw-input-row{display:flex;align-items:flex-end;gap:10px}
      .aiw-input{flex:1;resize:none;min-height:44px;max-height:120px;padding:10px 12px;border:1px solid #e2e8f0;border-radius:12px;font:400 14px/1.45 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:#fff;color:#0f172a;transition:border-color .15s,box-shadow .15s}
      .aiw-input::placeholder{color:#94a3b8}
      .aiw-input:focus{outline:none;border-color:#93c5fd;box-shadow:0 0 0 3px rgba(37,99,235,.12)}
      .aiw-input:disabled{opacity:.65;background:#f8fafc}
      .aiw-send{min-width:76px;min-height:44px;padding:0 16px;border:none;border-radius:12px;cursor:pointer;font:600 13px/1 system-ui,-apple-system,Segoe UI,Roboto,sans-serif;background:linear-gradient(135deg,#2563eb,#7c3aed);color:#fff;box-shadow:0 2px 10px rgba(37,99,235,.25);transition:filter .15s,box-shadow .15s,opacity .15s}
      .aiw-send:hover:not(:disabled){filter:brightness(1.06);box-shadow:0 4px 14px rgba(37,99,235,.3)}
      .aiw-send:disabled{opacity:.5;cursor:not-allowed;filter:none}
      @media (max-width:640px){.aiw-panel{right:8px;left:8px;bottom:78px;width:auto;height:68vh;max-height:85vh}.aiw-btn{right:12px;bottom:12px}}
    `;
    document.head.appendChild(style);
  }
  function createEl(tag, cls, text) {
    const el = document.createElement(tag);
    if (cls) el.className = cls;
    if (typeof text === "string") el.textContent = text;
    return el;
  }
  function debounce(fn, delay) {
    let t = null;
    return function (...args) {
      if (t) clearTimeout(t);
      t = setTimeout(() => fn.apply(this, args), delay);
    };
  }
  function escapeHtml(input) {
    return String(input)
      .replace(/&/g, "&amp;")
      .replace(/</g, "&lt;")
      .replace(/>/g, "&gt;")
      .replace(/"/g, "&quot;")
      .replace(/'/g, "&#39;");
  }
  function formatMessage(text) {
    const safe = escapeHtml(text);
    return safe
      .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
      .replace(/\n/g, "<br>");
  }
  function createMessageEl(roleClass, content) {
    const el = createEl("div", `aiw-msg ${roleClass}`);
    el.innerHTML = formatMessage(content);
    return el;
  }
  function parseSseChunk(buffer, onDelta) {
    const parts = buffer.split("\n\n");
    const remain = parts.pop() ?? "";
    for (const block of parts) {
      const lines = block.split("\n");
      for (const line of lines) {
        if (!line.startsWith("data:")) continue;
        const payload = line.slice(5).trim();
        if (!payload || payload === "[DONE]") continue;
        try {
          const json = JSON.parse(payload);
          const delta = json?.choices?.[0]?.delta?.content;
          if (delta) onDelta(delta);
        } catch (_e) {}
      }
    }
    return remain;
  }
  function init(config) {
    injectStyles();
    const endpoint = config.endpoint || "/api/chat";
    const historyEndpoint = config.historyEndpoint || "/api/chat/history";
    const isAuthenticated = config.authenticated === true;
    const botName = config.botName || "Trợ lý AI";
    const maxMessages = Number(config.maxMessages || DEFAULT_MAX_MESSAGES);
    const greeting = config.greeting || "Xin chào! Mình có thể hỗ trợ thông tin sản phẩm, đơn hàng và giao hàng cho bạn.";
    const placeholder = config.placeholder || "Nhập nội dung… (Enter gửi, Shift+Enter xuống dòng)";
    const enableStreaming = config.enableStreaming !== false;
    const sendLabelIdle = "Gửi";
    const sendLabelBusy = "Đang gửi…";
    let isSending = false;
    let messages = [];
    let conversationId = null;
    let lastSendAt = 0;
    try {
      const raw = localStorage.getItem(STORAGE_KEY);
      if (raw) messages = JSON.parse(raw);
    } catch (_e) {}
    try {
      const rawConversationId = localStorage.getItem(STORAGE_CONVERSATION_KEY);
      if (rawConversationId) conversationId = Number(rawConversationId) || null;
    } catch (_e) {}
    const guestToken = ensureGuestToken();
    const btn = createEl("button", "aiw-btn");
    btn.setAttribute("type", "button");
    btn.setAttribute("aria-label", "Mở chat");
    btn.setAttribute("aria-expanded", "false");
    btn.setAttribute("aria-haspopup", "dialog");
    btn.innerHTML = `<svg viewBox="0 0 24 24" width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>`;
    const panel = createEl("section", "aiw-panel aiw-hidden");
    panel.setAttribute("role", "dialog");
    panel.setAttribute("aria-modal", "true");
    panel.setAttribute("aria-label", "Trò chuyện với trợ lý");
    panel.setAttribute("aria-hidden", "true");
    const header = createEl("div", "aiw-header");
    const title = createEl("div", "aiw-title", botName);
    const actions = createEl("div", "aiw-actions");
    const clearBtn = createEl("button", "aiw-action-btn aiw-action-btn--clear", "Xóa");
    clearBtn.setAttribute("type", "button");
    const closeBtn = createEl("button", "aiw-action-btn", "Đóng");
    closeBtn.setAttribute("type", "button");
    actions.append(clearBtn, closeBtn);
    header.append(title, actions);
    const list = createEl("div", "aiw-messages");
    const errorEl = createEl("div", "aiw-error aiw-hidden");
    const inputWrap = createEl("div", "aiw-input-wrap");
    const inputRow = createEl("div", "aiw-input-row");
    const textarea = createEl("textarea", "aiw-input");
    textarea.placeholder = placeholder;
    const sendBtn = createEl("button", "aiw-send", sendLabelIdle);
    sendBtn.setAttribute("type", "button");
    sendBtn.setAttribute("aria-busy", "false");
    inputRow.append(textarea, sendBtn);
    inputWrap.append(inputRow);
    panel.append(header, list, errorEl, inputWrap);
    document.body.append(btn, panel);
    function persist() {
      messages = messages.slice(-maxMessages);
      localStorage.setItem(STORAGE_KEY, JSON.stringify(messages));
      if (conversationId) {
        localStorage.setItem(STORAGE_CONVERSATION_KEY, String(conversationId));
      } else {
        localStorage.removeItem(STORAGE_CONVERSATION_KEY);
      }
    }
    function scrollBottom() {
      list.scrollTop = list.scrollHeight;
    }
    function render() {
      list.innerHTML = "";
      if (!messages.length) {
        const hello = createMessageEl("aiw-bot", greeting);
        list.appendChild(hello);
      } else {
        messages.forEach((m) => {
          const roleClass = m.role === "user" ? "aiw-user" : "aiw-bot";
          list.appendChild(createMessageEl(roleClass, m.content));
        });
      }
      scrollBottom();
    }
    function setError(message) {
      if (!message) {
        errorEl.textContent = "";
        errorEl.classList.add("aiw-hidden");
      } else {
        errorEl.textContent = message;
        errorEl.classList.remove("aiw-hidden");
      }
    }
    function setSending(state) {
      isSending = state;
      sendBtn.disabled = state;
      textarea.disabled = state;
      sendBtn.textContent = state ? sendLabelBusy : sendLabelIdle;
      sendBtn.setAttribute("aria-busy", state ? "true" : "false");
    }
    function openPanel() {
      panel.classList.remove("aiw-hidden");
      panel.setAttribute("aria-hidden", "false");
      btn.setAttribute("aria-expanded", "true");
      scrollBottom();
      requestAnimationFrame(scrollBottom);
      textarea.focus();
    }
    function closePanel() {
      panel.classList.add("aiw-hidden");
      panel.setAttribute("aria-hidden", "true");
      btn.setAttribute("aria-expanded", "false");
      btn.focus();
    }
    function addTyping() {
      const box = createEl("div", "aiw-msg aiw-bot");
      box.dataset.typing = "1";
      box.innerHTML = `<span class="aiw-typing"><span class="aiw-dot"></span><span class="aiw-dot"></span><span class="aiw-dot"></span></span>`;
      list.appendChild(box);
      scrollBottom();
      return box;
    }
    async function loadHistoryIfNeeded() {
      if (!isAuthenticated) return;
      try {
        const res = await fetch(historyEndpoint, {
          method: "GET",
          credentials: "same-origin",
          headers: {
            Accept: "application/json",
            "X-Requested-With": "XMLHttpRequest",
          },
        });
        if (!res.ok) return;
        const data = await res.json();
        if (Number(data?.conversation_id) > 0) {
          conversationId = Number(data.conversation_id);
        }
        if (Array.isArray(data?.messages) && data.messages.length > 0) {
          messages = data.messages
            .map((m) => ({
              role: m?.role === "user" ? "user" : "assistant",
              content: String(m?.content || "").trim(),
            }))
            .filter((m) => (m.role === "user" || m.role === "assistant") && m.content !== "")
            .slice(-maxMessages);
          persist();
        }
      } catch (_e) {}
    }
    async function sendMessage() {
      const now = Date.now();
      if (now - lastSendAt < 400 || isSending) return;
      lastSendAt = now;
      const content = textarea.value.trim();
      if (!content) return;
      if (content.length > 2000) {
        setError("Tin nhắn quá dài. Tối đa 2000 ký tự.");
        return;
      }
      setError("");
      setSending(true);
      textarea.value = "";
      messages.push({ role: "user", content });
      persist();
      render();
      const typingEl = addTyping();
      try {
        const payload = {
          messages,
          stream: enableStreaming,
          conversation_id: conversationId || undefined,
          guest_token: guestToken,
        };
        const res = await fetch(endpoint, {
          method: "POST",
          credentials: "same-origin",
          headers: {
            "Content-Type": "application/json",
            Accept: enableStreaming ? "application/json, text/event-stream" : "application/json",
            "X-Requested-With": "XMLHttpRequest",
          },
          body: JSON.stringify(payload),
        });
        if (!res.ok) {
          let serverMessage = "";
          const retryAfter = res.headers.get("retry-after");
          try {
            const errBody = await res.json();
            serverMessage = String(errBody?.message || "").trim();
            if ((!serverMessage || serverMessage === "HTTP 429") && res.status === 429) {
              const retryFromBody = errBody?.retry_after;
              const retryVal = retryFromBody ?? retryAfter;
              if (retryVal) serverMessage = "Bạn gửi quá nhanh. Vui lòng đợi " + retryVal + " giây rồi thử lại.";
            }
            if (!serverMessage && errBody?.errors) {
              const keys = Object.keys(errBody.errors);
              if (keys.length) {
                const firstError = errBody.errors[keys[0]]?.[0];
                serverMessage = String(firstError || "").trim();
              }
            }
          } catch (_e) {}
          if (res.status === 429) {
            const retryVal = retryAfter || "vài giây";
            serverMessage = serverMessage || ("Bạn gửi quá nhanh. Vui lòng đợi " + retryVal + " rồi thử lại.");
          }
          throw new Error(serverMessage || `HTTP ${res.status}`);
        }
        let assistantText = "";
        const contentType = res.headers.get("content-type") || "";
        if (enableStreaming && contentType.includes("text/event-stream") && res.body) {
          const cidHeader = res.headers.get("x-conversation-id");
          if (cidHeader && Number(cidHeader) > 0) {
            conversationId = Number(cidHeader);
          }
          const reader = res.body.getReader();
          const decoder = new TextDecoder();
          let buf = "";
          typingEl.textContent = "";
          while (true) {
            const { done, value } = await reader.read();
            if (done) break;
            buf += decoder.decode(value, { stream: true });
            buf = parseSseChunk(buf, (delta) => {
              assistantText += delta;
              typingEl.innerHTML = formatMessage(assistantText);
              scrollBottom();
            });
          }
        } else {
          const data = await res.json();
          if (Number(data?.conversation_id) > 0) {
            conversationId = Number(data.conversation_id);
          }
          assistantText = String(data.reply || "").trim();
          typingEl.innerHTML = formatMessage(assistantText);
        }
        const finalText = assistantText || "Xin lỗi, mình chưa thể trả lời lúc này.";
        typingEl.remove();
        messages.push({ role: "assistant", content: finalText });
        persist();
        render();
      } catch (e) {
        typingEl.remove();
        setError(e?.message || "Không thể kết nối AI lúc này. Vui lòng thử lại sau.");
      } finally {
        setSending(false);
        textarea.focus();
      }
    }
    const debouncedSend = debounce(sendMessage, 120);
    sendBtn.addEventListener("click", debouncedSend);
    textarea.addEventListener("keydown", (e) => {
      if (e.key === "Enter" && !e.shiftKey) {
        e.preventDefault();
        debouncedSend();
      }
    });
    clearBtn.addEventListener("click", () => {
      messages = [];
      conversationId = null;
      persist();
      render();
      setError("");
    });
    closeBtn.addEventListener("click", () => closePanel());
    btn.addEventListener("click", () => {
      if (panel.classList.contains("aiw-hidden")) {
        openPanel();
      } else {
        closePanel();
      }
    });
    document.addEventListener("keydown", function onDocKey(e) {
      if (e.key !== "Escape") return;
      if (panel.classList.contains("aiw-hidden")) return;
      closePanel();
    });
    loadHistoryIfNeeded().finally(() => {
      render();
    });
  }

  function ensureGuestToken() {
    try {
      let token = localStorage.getItem(STORAGE_GUEST_TOKEN_KEY);
      if (token) return token;
      if (window.crypto && window.crypto.randomUUID) {
        token = window.crypto.randomUUID();
      } else {
        token = "g_" + Date.now() + "_" + Math.random().toString(36).slice(2);
      }
      localStorage.setItem(STORAGE_GUEST_TOKEN_KEY, token);
      return token;
    } catch (_e) {
      return "g_" + Date.now();
    }
  }
  window.AIChatWidget = { init };
})();
