/* Pz-LinkCard block editor integration. */

(() => {
	const { wp, pz_lkc_block_icon: blockIcon } = window;
	if (!wp?.blocks || !wp?.element || !wp?.data || !wp?.blockEditor || !wp?.hooks || !wp?.compose) return;

	const { createBlock, registerBlockType, registerBlockVariation } = wp.blocks;
	const { createElement: el, useEffect, useRef, useState } = wp.element;
	const { useDispatch, useSelect } = wp.data;
	const { store: blockEditorStore } = wp.blockEditor;
	const useEditorBlockProps = wp.blockEditor.useBlockProps || ((props) => props);
	const { addFilter } = wp.hooks;
	const { createHigherOrderComponent } = wp.compose;
	const ServerSideRender = wp.serverSideRender;
	const blockName = blockIcon?.blockName || "pz-linkcard/linkcard";
	const defaultShortcode = (blockIcon?.shortcode || "blogcard").replace(/[^a-zA-Z0-9]/g, "") || "blogcard";
	const blockTitle = blockIcon?.title || "Pz-LinkCard";
	const urlPlaceholder = blockIcon?.placeholder || "Enter the URL and press Enter";
	const blockDescription = blockIcon?.description || "Display the linked page as a LinkCard.";
	const searchResultsLabel = blockIcon?.searchResults || "Search results";
	const shortcodes = Array.from(
		new Set(
			(blockIcon?.shortcodes || [defaultShortcode])
				.map((name) => String(name || "").replace(/[^a-zA-Z0-9]/g, ""))
				.filter(Boolean)
		)
	);
	if (!shortcodes.includes(defaultShortcode)) shortcodes.unshift(defaultShortcode);

	const icon = {
		src: () =>
			el(
				"svg",
				{
					viewBox: "0 0 512 512",
					width: "24",
					height: "24",
					role: "img",
					"aria-hidden": "true",
					focusable: "false",
				},
				el("path", {
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "38",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					d: "M 280,385 H 95 C 65,385 40,360 40,330 V 135 C 40,105 65,80 95,80 H 417 C 447,80 472,105 472,135 V 250",
				}),
				el(
					"text",
					{
						x: "76",
						y: "315",
						fill: "currentColor",
						fontFamily: "Georgia, serif",
						fontSize: "245",
						fontWeight: "700",
					},
					"Pz"
				),
				el("path", {
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "38",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					d: "m 350,313 42,-42 a 32,32 0 0 1 45,45 l -22,22",
				}),
				el("path", {
					fill: "none",
					stroke: "currentColor",
					strokeWidth: "38",
					strokeLinecap: "round",
					strokeLinejoin: "round",
					d: "m 360,353 -27,27 a 32,32 0 0 0 45,45 l 42,-42",
				})
			),
	};

	const escapeRegExp = (value) => String(value).replace(/[.*+?^${}()|[\]\\]/g, "\\$&");
	const decodeShortcodeAttribute = (value) =>
		String(value || "")
			.replace(/&quot;/g, '"')
			.replace(/&#039;/g, "'")
			.replace(/&#91;/g, "[")
			.replace(/&#93;/g, "]")
			.replace(/&amp;/g, "&");
	const escapeShortcodeAttribute = (value) =>
		String(value || "")
			.replace(/&/g, "&amp;")
			.replace(/"/g, "&quot;")
			.replace(/\[/g, "&#91;")
			.replace(/\]/g, "&#93;");
	const buildShortcodeText = (url, shortcodeName = defaultShortcode, sourceText = "") => {
		const text = String(sourceText || "");
		const nextUrl = `url="${escapeShortcodeAttribute(url)}"`;
		if (text) {
			const replaced = text.replace(/\burl\s*=\s*(?:"[^"]*(?:"|$)|'[^']*(?:'|$)|[^\s\]]+)/i, nextUrl);
			if (replaced !== text) return replaced;
		}
		return `[${shortcodeName} ${nextUrl}]`;
	};
	const getTextContent = (value) => {
		if (value && typeof value.textContent === "string") {
			const clone = value.cloneNode(true);
			clone.querySelectorAll("br").forEach((br) => br.replaceWith("\n"));
			return clone.textContent;
		}
		const text = String(value || "");
		const template = window.document.createElement("template");
		template.innerHTML = text;
		const content = template.content;
		content.querySelectorAll("br").forEach((br) => br.replaceWith("\n"));
		return content.textContent || text;
	};
	const parseShortcode = (text) => {
		const shortcodeText = getTextContent(text)
			.replace(/^\s*<p[^>]*>/i, "")
			.replace(/<\/p>\s*$/i, "");
		const shortcodeNames = shortcodes.map(escapeRegExp).join("|");
		const pattern = new RegExp("^\\s*\\[(" + shortcodeNames + ")\\b([^\\]]*)(?:\\]\\s*)?$", "i");
		const match = shortcodeText.match(pattern);
		if (!match) return null;

		const urlMatch = String(match[2] || "").match(/\burl\s*=\s*(?:"([^"]*)"?|'([^']*)'?|([^\s\]]+))/i);
		if (!urlMatch) return null;

		return {
			shortcode: match[1],
			url: decodeShortcodeAttribute(urlMatch[1] ?? urlMatch[2] ?? urlMatch[3] ?? ""),
			text: shortcodeText,
		};
	};
	const parseShortcodes = (text) => {
		const html = String(text || "");
		// Keep parsed HTML inert; only text is used for shortcode conversion.
		const template = window.document.createElement("template");
		template.innerHTML = html;
		const nodes = template.content.children.length
			? Array.from(template.content.children)
			: getTextContent(html).split(/\r?\n/);

		const parseShortcodesText = (value) => {
			let source = getTextContent(value).trim();
			if (!source) {
				return [];
			}

			const shortcodeNames = shortcodes.map(escapeRegExp).join("|");
			const pattern = new RegExp("\\[(" + shortcodeNames + ")\\b([^\\]]*)\\]", "gi");
			const shortcodeItems = [];
			let lastIndex = 0;
			let match;

			while ((match = pattern.exec(source)) !== null) {
				if (source.slice(lastIndex, match.index).trim()) {
					return [];
				}

				const parsed = parseShortcode(match[0]);
				if (!parsed) {
					return [];
				}

				shortcodeItems.push(parsed);
				lastIndex = pattern.lastIndex;
			}

			if (source.slice(lastIndex).trim()) {
				return [];
			}

			return shortcodeItems;
		};

		return nodes.reduce((items, node) => {
			if (items === null) {
				return null;
			}

			const parsedItems = parseShortcodesText(node);
			if (parsedItems.length) {
				return items.concat(parsedItems);
			}

			return getTextContent(node).trim() ? null : items;
		}, []) || [];
	};
	const isPzShortcodeBlock = (attributes) => parseShortcodes(attributes?.text).length > 0;
	const isLikelyUrl = (value) => {
		const text = String(value || "").trim();
		if (!/^(https?|file|ftp|data|ogg):\/\//i.test(text)) return false;
		try {
			return ["http:", "https:", "file:", "ftp:", "data:", "ogg:"].includes(new URL(text).protocol);
		} catch (error) {
			return false;
		}
	};

	const PzLinkCardEditor = ({ url, shortcodeName, commitUrl, clientId }) => {
		const { removeBlock, selectBlock } = useDispatch(blockEditorStore);
		const [tempUrl, setTempUrl] = useState(url || "");
		const [searchResults, setSearchResults] = useState([]);
		const [selectedResultIndex, setSelectedResultIndex] = useState(null);
		const inputRef = useRef(null);
		const { isSelected, isPreviewMode } = useSelect(
			(select) => ({
				isSelected: select(blockEditorStore).getSelectedBlockClientId() === clientId,
				isPreviewMode: Boolean(select(blockEditorStore).getSettings()?.isPreviewMode),
			}),
			[clientId]
		);

		useEffect(() => {
			setTempUrl(url || "");
		}, [url]);
		useEffect(() => {
			const keyword = String(tempUrl || "").trim();
			if (!keyword || isLikelyUrl(keyword) || !blockIcon?.ajaxUrl || !blockIcon?.searchNonce) {
				setSearchResults([]);
				return undefined;
			}

			const controller = new AbortController();
			const timer = window.setTimeout(() => {
				const body = new URLSearchParams({
					action: "pz_lkc_mce_post_search",
					nonce: blockIcon.searchNonce,
					keyword,
				});
				fetch(blockIcon.ajaxUrl, {
					method: "POST",
					headers: { "Content-Type": "application/x-www-form-urlencoded; charset=UTF-8" },
					credentials: "same-origin",
					body: body.toString(),
					signal: controller.signal,
				})
					.then((response) => response.json())
					.then((result) => {
						setSearchResults(result?.success && Array.isArray(result.data) ? result.data : []);
					})
					.catch((error) => {
						if (error.name !== "AbortError") setSearchResults([]);
					});
			}, 250);

			return () => {
				window.clearTimeout(timer);
				controller.abort();
			};
		}, [tempUrl]);
		const showUrlEditor = isSelected || !url;
		const focusAndSelectUrl = () => {
			inputRef.current?.focus();
			inputRef.current?.select();
		};
		const wasSelectedRef = useRef(false);
		useEffect(() => {
			if (isSelected && !wasSelectedRef.current) {
				window.setTimeout(focusAndSelectUrl, 0);
			}
			wasSelectedRef.current = isSelected;
		}, [isSelected]);
		const selectSearchResult = (item) => {
			setTempUrl(item.url);
			setSearchResults([]);
			commitUrl(item.url);
			window.setTimeout(() => {
				inputRef.current?.focus();
				inputRef.current?.select();
			}, 0);
		};
		const blockProps = useEditorBlockProps({
			className: "pz-linkcard-block-editor",
			tabIndex: -1,
			onFocus: (event) => {
				if (event.target === event.currentTarget) focusAndSelectUrl();
			},
			onClick: (event) => {
				if (event.target.closest("a")) {
					event.preventDefault();
					event.stopPropagation();
				}
			},
			onKeyDown: (event) => {
				if (
					isSelected &&
					event.target === event.currentTarget &&
					(event.key === "Delete" || event.key === "Backspace")
				) {
					event.preventDefault();
					removeBlock(clientId);
				}
			},
			style: {
				backgroundColor: showUrlEditor ? "rgba(240, 250, 255, 0.2)" : "transparent",
				border: showUrlEditor ? "1px solid #2277bb" : "0",
				borderRadius: showUrlEditor ? "4px" : "0",
				boxSizing: "border-box",
				padding: showUrlEditor ? "12px" : "0",
			},
		});
		if (isPreviewMode && blockIcon?.previewUrl) {
			return el("img", {
				...blockProps,
				className: `${blockProps.className || ""} pz-linkcard-block-inserter-preview`.trim(),
				src: blockIcon.previewUrl,
				alt: blockTitle,
				style: {
					display: "block",
					width: "100%",
					height: "auto",
					margin: 0,
					padding: 0,
					border: 0,
					background: "transparent",
				},
			});
		}

		return el(
			"div",
			blockProps,
			showUrlEditor
				? el(
						"div",
						{
							style: {
								color: "#111827",
								fontSize: "13px",
								fontWeight: "700",
								lineHeight: "1.4",
								marginBottom: "6px",
							},
					},
						blockTitle
				  )
				: null,
			showUrlEditor
				? el(
						"div",
						{ className: "pz-block-post-search-combobox" },
						el("input", {
							ref: inputRef,
							type: "text",
							inputMode: "url",
							value: tempUrl,
							placeholder: urlPlaceholder,
							role: "combobox",
							"aria-autocomplete": "list",
							"aria-expanded": searchResults.length > 0,
							"aria-controls": `pz-block-post-search-results-${clientId}`,
							onChange: (event) => {
								setTempUrl(event.target.value);
								setSelectedResultIndex(null);
							},
							onKeyDown: (event) => {
								if (event.key === "Enter") {
									event.preventDefault();
									if (searchResults.length) selectSearchResult(searchResults[0]);
									else if (isLikelyUrl(tempUrl)) commitUrl(tempUrl.trim());
								} else if (event.key === "ArrowDown") {
									if (searchResults.length) {
										event.preventDefault();
										event.currentTarget.nextElementSibling?.querySelector("button")?.focus();
									} else {
										const nextClientId = wp.data.select(blockEditorStore).getNextBlockClientId?.(clientId);
										if (nextClientId) {
											event.preventDefault();
											selectBlock(nextClientId, 0);
										}
									}
								}
							},
							onBlur: () => {
								if (isLikelyUrl(tempUrl)) commitUrl(tempUrl.trim());
							},
						}),
						searchResults.length
							? el(
									"div",
									{
										id: `pz-block-post-search-results-${clientId}`,
										className: "pz-block-post-search-results",
										role: "listbox",
										"aria-label": searchResultsLabel,
									},
									searchResults.map((item, index) =>
										el(
											"button",
											{
												type: "button",
												className: `pz-block-post-search-result${selectedResultIndex === index ? " is-selected" : ""}`,
												key: `${item.url}-${index}`,
												title: item.title,
												onMouseDown: (event) => event.preventDefault(),
												onMouseEnter: (event) => event.currentTarget.focus(),
												onMouseMove: (event) => {
													if (event.currentTarget.ownerDocument.activeElement !== event.currentTarget) event.currentTarget.focus();
												},
												onFocus: () => setSelectedResultIndex(index),
												onBlur: (event) => {
													if (!event.currentTarget.parentElement?.contains(event.relatedTarget)) {
														setSelectedResultIndex(null);
													}
												},
												onClick: () => selectSearchResult(item),
												onKeyDown: (event) => {
													const results = event.currentTarget.parentElement;
													const buttons = Array.from(results.querySelectorAll("button"));
													const pageFocus = (direction) => {
														const viewportTop = results.scrollTop;
														const viewportBottom = viewportTop + results.clientHeight;
														const visibleCount = Math.max(1, buttons.filter((button) =>
															button.offsetTop >= viewportTop && button.offsetTop + button.offsetHeight <= viewportBottom
														).length);
														const targetIndex = Math.max(0, Math.min(buttons.length - 1, index + direction * visibleCount));
														const target = buttons[targetIndex];
														if (!target) return;
														target.focus({ preventScroll: true });
														const targetTop = target.offsetTop;
														const targetBottom = targetTop + target.offsetHeight;
														if (targetTop < results.scrollTop) {
															results.scrollTop = targetTop;
														} else if (targetBottom > results.scrollTop + results.clientHeight) {
															results.scrollTop = targetBottom - results.clientHeight;
														}
													};
													if (event.key === "ArrowDown") {
														event.preventDefault();
														(buttons[index + 1] || buttons[index]).focus();
													} else if (event.key === "ArrowUp") {
														event.preventDefault();
														if (index === 0) inputRef.current?.focus();
														else buttons[index - 1].focus();
													} else if (event.key === "Home") {
														event.preventDefault();
														buttons[0]?.focus();
													} else if (event.key === "End") {
														event.preventDefault();
														buttons[buttons.length - 1]?.focus();
													} else if (event.key === "PageDown") {
														event.preventDefault();
														pageFocus(1);
													} else if (event.key === "PageUp") {
														event.preventDefault();
														pageFocus(-1);
													} else if (event.key === "Escape") {
														event.preventDefault();
														event.stopPropagation();
														inputRef.current?.focus();
													} else if (event.key === "Enter") {
														event.preventDefault();
														selectSearchResult(item);
													}
												},
											},
											el(
												"span",
												{ className: "pz-block-post-search-result-body" },
												el("span", { className: "pz-block-post-search-result-title" }, item.title),
												item.published_date || item.modified_date
													? el(
															"span",
															{ className: "pz-block-post-search-result-date" },
															item.published_date
																	? el("span", { className: "pz-post-search-date-label" }, blockIcon?.postDate || "Post Date")
																: null,
													item.published_date || null,
													item.modified_date &&
													String(item.modified_date).trim() !== String(item.published_date || "").trim()
																? el(
																		"span",
																		null,
																		item.published_date ? "　" : null,
																		el("span", { className: "pz-post-search-date-label" }, blockIcon?.modifiedDate || "Modified Date"),
																		item.modified_date
																  )
																: null
													  )
													: null,
												item.excerpt
													? el("span", { className: "pz-block-post-search-result-excerpt" }, item.excerpt)
													: null
											),
											item.thumbnail
												? el("img", {
													className: "pz-block-post-search-result-thumbnail",
													src: item.thumbnail,
													alt: "",
													loading: "lazy",
												})
												: null
										)
									)
							  )
							: null
				  )
				: null,
			url && ServerSideRender
				? el(ServerSideRender, {
						block: blockName,
						attributes: { url, shortcode: shortcodeName || defaultShortcode },
				  })
				: null
		);
	};

	registerBlockVariation("core/shortcode", {
		name: "pz-linkcard",
		title: blockTitle,
		description: blockDescription,
		icon,
		example: {
			viewportWidth: 480,
		},
		attributes: {
			text: buildShortcodeText("", defaultShortcode),
		},
		isActive: isPzShortcodeBlock,
	});

	addFilter(
		"editor.BlockEdit",
		"pz-linkcard/shortcode-edit",
		createHigherOrderComponent(
			(BlockEdit) =>
				(props) => {
					const { replaceBlocks } = useDispatch(blockEditorStore);
					if (props.name !== "core/shortcode" || !isPzShortcodeBlock(props.attributes)) {
						return el(BlockEdit, props);
					}

					const parsedItems = parseShortcodes(props.attributes.text);

					useEffect(() => {
						if (parsedItems.length > 1) {
							replaceBlocks(
								[props.clientId],
								parsedItems.map((item) => createBlock("core/shortcode", { text: item.text.trim() }))
							);
						}
					}, [props.clientId, parsedItems.map((item) => item.text).join("\n"), replaceBlocks]);

					if (parsedItems.length !== 1) {
						return el(BlockEdit, props);
					}

					const parsed = parsedItems[0];
					return el(PzLinkCardEditor, {
						url: parsed.url,
						shortcodeName: parsed.shortcode,
						clientId: props.clientId,
						commitUrl: (nextUrl) =>
							props.setAttributes({
								text: buildShortcodeText(nextUrl, parsed.shortcode, parsed.text),
							}),
					});
				},
			"withPzLinkCardShortcodeEdit"
		)
	);

	addFilter(
		"editor.BlockEdit",
		"pz-linkcard/paragraph-to-shortcode",
		createHigherOrderComponent(
			(BlockEdit) =>
				(props) => {
					const content = props.name === "core/paragraph" ? props.attributes?.content : "";
					const parsedItems = parseShortcodes(content);
					const { replaceBlock } = useDispatch(blockEditorStore);
					const { replaceBlocks } = useDispatch(blockEditorStore);

					useEffect(() => {
						if (props.name !== "core/paragraph" || !parsedItems.length) {
							return;
						}
						if (parsedItems.length === 1) {
							replaceBlock(props.clientId, createBlock("core/shortcode", { text: parsedItems[0].text.trim() }));
							return;
						}
						replaceBlocks(
							[props.clientId],
							parsedItems.map((item) => createBlock("core/shortcode", { text: item.text.trim() }))
						);
					}, [props.clientId, props.name, parsedItems.map((item) => item.text).join("\n"), replaceBlock, replaceBlocks]);

					return el(BlockEdit, props);
				},
			"withPzLinkCardParagraphToShortcode"
		)
	);

	registerBlockType(blockName, {
		apiVersion: 3,
		title: blockTitle,
		icon,
		category: "widgets",
		supports: {
			inserter: false,
		},
		attributes: {
			url: {
				type: "string",
				default: "",
			},
			shortcode: {
				type: "string",
				default: "",
			},
		},
		transforms: {
			from: [
				...shortcodes.map((shortcode) => ({
					type: "shortcode",
					tag: shortcode,
					attributes: {
						url: {
							type: "string",
							shortcode: ({ named }) => named?.url || "",
						},
					},
				})),
				{
					type: "raw",
					selector: "p",
					isMatch: (node) => parseShortcode(node),
					transform: (node) => {
						const parsed = parseShortcode(node);
						return parsed
							? createBlock("core/shortcode", { text: parsed.text.trim() })
							: createBlock("core/paragraph", { content: getTextContent(node) });
					},
				},
			],
		},
		edit: ({ attributes, clientId }) => {
			const { replaceBlock } = useDispatch(blockEditorStore);
			const url = attributes.url || "";

			useEffect(() => {
				if (url) {
					replaceBlock(clientId, createBlock("core/shortcode", { text: buildShortcodeText(url) }));
				}
			}, [clientId, replaceBlock, url]);

			return el(PzLinkCardEditor, {
				url,
				shortcodeName: defaultShortcode,
				clientId,
				commitUrl: (nextUrl) =>
					replaceBlock(clientId, createBlock("core/shortcode", { text: buildShortcodeText(nextUrl) })),
			});
		},
		save: () => null,
	});
})();
