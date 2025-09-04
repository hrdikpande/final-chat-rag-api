(function(){
	function $(sel, root){ return (root||document).querySelector(sel); }
	function el(tag, cls){ const e=document.createElement(tag); if(cls) e.className=cls; return e; }

	function appendMessage(container, role, text){
		const item = el('div', 'rag-chat-message ' + role);
		item.textContent = text;
		container.appendChild(item);
		container.scrollTop = container.scrollHeight;
	}

	document.addEventListener('click', function(e){
		const toggle = e.target.closest('.rag-chat-toggle');
		if(!toggle) return;
		const widget = toggle.closest('.rag-chat-widget');
		const win = $('.rag-chat-window', widget);
		const hidden = win.hasAttribute('hidden');
		if(hidden) win.removeAttribute('hidden'); else win.setAttribute('hidden','hidden');
	});

	document.addEventListener('submit', async function(e){
		const form = e.target.closest('.rag-chat-form');
		if(!form) return;
		e.preventDefault();
		const widget = form.closest('.rag-chat-widget');
		const messages = $('.rag-chat-messages', widget);
		const input = form.querySelector('input[name="question"]');
		const question = input.value.trim();
		if(!question) return;
		appendMessage(messages, 'user', question);
		input.value = '';

		try{
			const res = await fetch(RAG_CHAT.endpoint, {
				method: 'POST',
				headers: { 'Content-Type': 'application/json', 'X-WP-Nonce': RAG_CHAT.nonce },
				body: JSON.stringify({ question, sessionId: getSessionId(), publicNonce: RAG_CHAT.publicNonce })
			});
			const data = await res.json();
			appendMessage(messages, 'assistant', data.answer || '');
		}catch(err){
			appendMessage(messages, 'assistant', 'Sorry, something went wrong.');
		}
	});

	function getSessionId(){
		const key = 'rag_chat_sid';
		let sid = localStorage.getItem(key);
		if(!sid){
			sid = Math.random().toString(36).slice(2) + Date.now().toString(36);
			localStorage.setItem(key, sid);
		}
		return sid;
	}
})();

