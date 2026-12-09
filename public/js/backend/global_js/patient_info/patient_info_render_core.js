/* Patient Info Renderer - Core helpers and readable rich text */
(function (w) {
    "use strict";
    w.PatientInfoRender = w.PatientInfoRender || {};
    const api = w.PatientInfoRender;

    api.escape = (value) =>
        String(value ?? "").replace(
            /[&<>"']/g,
            (c) =>
                ({
                    "&": "&amp;",
                    "<": "&lt;",
                    ">": "&gt;",
                    '"': "&quot;",
                    "'": "&#039;",
                })[c],
        );

    api.normalizeReportText = (input) =>
        String(input ?? "")
            .replace(/<\\\//g, "</")
            .replace(/\\r\\n|\\n|\\r/g, "\n")
            .replace(/\\"/g, '"')
            .replace(/\r\n?/g, "\n")
            .replace(/^\s*["']|["']\s*$/g, "")
            .trim();

    api.sanitizeRichHtml = (html) => {
        const doc = new DOMParser().parseFromString(
            String(html || ""),
            "text/html",
        );
        const allowed = new Set([
            "P",
            "BR",
            "STRONG",
            "B",
            "EM",
            "I",
            "U",
            "UL",
            "OL",
            "LI",
            "BLOCKQUOTE",
            "H2",
            "H3",
            "H4",
            "H5",
            "H6",
            "DIV",
            "SPAN",
        ]);
        const blocked = new Set([
            "SCRIPT",
            "STYLE",
            "IFRAME",
            "OBJECT",
            "EMBED",
            "SVG",
            "MATH",
            "FORM",
        ]);
        function clean(node) {
            if (node.nodeType === Node.TEXT_NODE)
                return api.escape(node.nodeValue);
            if (node.nodeType !== Node.ELEMENT_NODE) return "";
            const tag = node.tagName;
            if (blocked.has(tag)) return "";
            const children = Array.from(node.childNodes).map(clean).join("");
            if (!allowed.has(tag)) return children;
            const align = node.style?.textAlign;
            const style = ["left", "right", "center", "justify"].includes(align)
                ? ` style="text-align:${align}"`
                : "";
            return `<${tag.toLowerCase()}${style}>${children}</${tag.toLowerCase()}>`;
        }
        return Array.from(doc.body.childNodes).map(clean).join("").trim();
    };

    api.markdownToHtml = (input) => {
        const source = api.normalizeReportText(input);
        if (!source) return "";
        const cleaned = source
            .replace(/<\/(?:p|li|ol|ul|h[1-6]|div|span)\s*>/gi, "")
            .replace(/<br\s*\/?>/gi, "\n");

        if (
            /<(?:p|div|h[1-6]|ul|ol|li|blockquote|strong|b|em|i|u|span)\b/i.test(
                cleaned,
            )
        ) {
            return api.sanitizeRichHtml(cleaned);
        }

        const out = [];
        let listType = null,
            paragraph = [];
        const inline = (text) =>
            api
                .escape(text)
                .replace(/\*\*(.+?)\*\*/g, "<strong>$1</strong>")
                .replace(/__(.+?)__/g, "<strong>$1</strong>")
                .replace(/(?<!\*)\*([^*]+)\*(?!\*)/g, "<em>$1</em>")
                .replace(/(?<!_)_([^_]+)_(?!_)/g, "<em>$1</em>");
        const closeList = () => {
            if (listType) {
                out.push(`</${listType}>`);
                listType = null;
            }
        };
        const flush = () => {
            if (paragraph.length) {
                out.push(`<p>${inline(paragraph.join(" "))}</p>`);
                paragraph = [];
            }
        };

        source.split("\n").forEach((raw) => {
            const line = raw.trim();
            if (!line) {
                flush();
                closeList();
                return;
            }
            const heading = line.match(/^(#{1,6})\s+(.+)$/);
            if (heading) {
                flush();
                closeList();
                const level = Math.min(6, Math.max(2, heading[1].length));
                out.push(`<h${level}>${inline(heading[2])}</h${level}>`);
                return;
            }
            const numbered = line.match(/^(?:\d+[.)]\s*)(.*)$/);
            const bullet = line.match(/^[-*•]\s+(.+)$/);
            if (numbered || bullet) {
                flush();
                const type = numbered ? "ol" : "ul";
                if (listType !== type) {
                    closeList();
                    out.push(`<${type}>`);
                    listType = type;
                }
                const item = (numbered ? numbered[1] : bullet[1]).trim();
                if (item) out.push(`<li>${inline(item)}</li>`);
                return;
            }
            closeList();
            paragraph.push(line);
        });
        flush();
        closeList();
        return api.sanitizeRichHtml(out.join(""));
    };

    api.richContent = (input) => {
        if (input === null || input === undefined || input === "")
            return '<span class="patient-info-empty">Not provided</span>';
        if (Array.isArray(input)) {
            const parts = input
                .map(api.richContent)
                .filter((html) => !html.includes("patient-info-empty"));
            return parts.length
                ? `<div class="patient-info-rich-stack">${parts.map((html) => `<div class="patient-info-rich-item">${html}</div>`).join("")}</div>`
                : '<span class="patient-info-empty">Not provided</span>';
        }
        if (typeof input === "object") {
            const title = input.title || input.label || input.name || "";
            const content =
                input.description ??
                input.value ??
                input.text ??
                input.content ??
                "";
            return `<div class="patient-info-rich-object">${title ? `<h6>${api.escape(title)}</h6>` : ""}${api.richContent(content)}</div>`;
        }
        return (
            api.markdownToHtml(input) ||
            '<span class="patient-info-empty">Not provided</span>'
        );
    };
    api.safeRichText = api.richContent;

    api.value = (data) => {
        if (data === null || data === undefined || data === "")
            return '<span class="patient-info-empty">Not provided</span>';
        if (typeof data === "boolean") return data ? "Yes" : "No";
        if (Array.isArray(data)) {
            const values = data
                .map((item) =>
                    item && typeof item === "object"
                        ? item.title ||
                          item.label ||
                          item.name ||
                          item.description ||
                          item.value ||
                          item.text ||
                          ""
                        : item,
                )
                .filter(Boolean);
            return values.length
                ? values.map(api.escape).join(", ")
                : '<span class="patient-info-empty">Not provided</span>';
        }
        if (typeof data === "object")
            return api.escape(
                data.name ||
                    data.title ||
                    data.label ||
                    data.value ||
                    JSON.stringify(data),
            );
        return api.escape(data);
    };

    api.field = (label, content, icon = "fa-info-circle", rich = false) => {
        const rendered = rich ? api.richContent(content) : api.value(content);
        return `<div class="patient-info-field ${rich ? "patient-info-field-rich" : ""}">
            <span><i class="fas ${api.escape(icon)}"></i>${api.escape(label)}</span>
            ${rich ? `<div class="patient-info-rich-text">${rendered}</div>` : `<strong>${rendered}</strong>`}
        </div>`;
    };
    api.richField = (label, content, icon = "fa-file-medical") =>
        api.field(label, content, icon, true);
    api.section = (
        title,
        icon,
        content,
    ) => `<section class="patient-info-section">
        <div class="patient-info-section-heading"><span class="patient-info-section-icon"><i class="fas ${api.escape(icon)}"></i></span><h6>${api.escape(title)}</h6></div>
        <div class="patient-info-fields">${content}</div></section>`;
    api.list = (items) =>
        !Array.isArray(items) || !items.length
            ? '<span class="patient-info-empty">No information available</span>'
            : `<div class="patient-info-report-list">${items.map((item) => `<article class="patient-info-report-card">${api.richContent(item)}</article>`).join("")}</div>`;
    api.stat = (label, count, icon) =>
        `<div class="patient-info-stat"><i class="fas ${api.escape(icon)}"></i><strong>${Number(count || 0)}</strong><span>${api.escape(label)}</span></div>`;
})(window);
