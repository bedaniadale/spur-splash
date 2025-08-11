<!-- Email Sender Tab (Modern UI) -->
<div id="content-sender" class="tab-content" role="tabpanel" aria-labelledby="tab-sender">
  <div class="max-w-3xl">
    <div class="mb-6">
      <h3 class="text-2xl font-bold text-gray-900">Email Campaign Composer</h3>
      <p class="text-sm text-gray-600 mt-1">Craft a one-time email for all subscribers. This send will be logged.</p>
    </div>

    <div class="rounded-2xl border border-gray-200 bg-white shadow-sm overflow-hidden">
      <!-- Header / Meta -->
      <div class="border-b border-gray-200 bg-gray-50/60 px-5 py-4 flex items-center justify-between">
        <div class="flex items-center gap-3">
          <span class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-600 text-white">
            <!-- paper-plane -->
            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M10.5 12L3 9l18-6-6 18-3-7.5z"/>
            </svg>
          </span>
          <div>
            <p class="text-sm font-medium text-gray-900">New campaign</p>
            <p class="text-xs text-gray-500">Sends to <span class="font-semibold">{{ isset($subscribersCount) ? number_format($subscribersCount) : 'all' }}</span> subscribers</p>
          </div>
        </div>
        <span class="text-xs text-gray-500">Autosave not enabled</span>
      </div>

      <form id="emailForm" action="{{ route('campaigns.store') }}" method="POST" class="p-5 space-y-6">
        @csrf



        <!-- Subject + Preheader -->
        <div class="grid gap-4">
          <div class="sm:col-span-2">
            <label for="emailSubject" class="block text-sm font-medium text-gray-700">Subject</label>
            <div class="mt-1 relative">
              <input id="emailSubject" name="subject" type="text" required
                     class="w-full rounded-lg border-gray-300 pr-16 focus:ring-2 focus:ring-indigo-500"
                     placeholder="Catchy subject that sets the hook" maxlength="150">
              <span class="pointer-events-none absolute right-2 top-1/2 -translate-y-1/2 text-xs text-gray-500" id="subjectCounter">0/150</span>
            </div>
            <p class="mt-1 text-xs text-gray-500">Aim for 41–60 characters for best open rates.</p>
          </div>


        </div>

        <!-- Body + Preview -->
        <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
          <div>
            <label for="emailBody" class="block text-sm font-medium text-gray-700">Body</label>
            <textarea id="emailBody" name="body" rows="12" required
                      class="mt-1 w-full rounded-lg border-gray-300 focus:ring-2 focus:ring-indigo-500"
                      placeholder="Write your message here... Use paragraphs, short lines, and a clear call-to-action."></textarea>
            <div class="mt-2 flex items-center justify-between">
              <p class="text-xs text-gray-500">Plain text now; you can paste HTML if supported by your sender.</p>
              <span class="text-xs text-gray-500" id="bodyCounter">0 chars</span>
            </div>
          </div>

          <div>
            <div class="flex items-center justify-between">
              <label class="text-sm font-medium text-gray-700">Live preview</label>
              <button type="button" id="clearBodyBtn" class="text-xs text-gray-500 hover:text-gray-700">Clear</button>
            </div>
            <div id="livePreview"
                 class="mt-1 h-[288px] overflow-auto rounded-lg border border-gray-200 bg-gray-50 p-4 text-sm text-gray-800 whitespace-pre-wrap">
              <span class="text-gray-400">Start typing to preview…</span>
            </div>
          </div>
        </div>

        <!-- Footer actions -->
        <div class="flex flex-col sm:flex-row gap-3 sm:items-center sm:justify-between pt-4 border-t border-gray-200">
          <div class="flex items-center gap-2">
            <input id="confirmAll" type="checkbox" class="rounded border-gray-300 text-indigo-600 focus:ring-indigo-500" required>
            <label for="confirmAll" class="text-sm text-gray-700">I confirm this will be sent to all subscribers.</label>
          </div>

          <div class="flex flex-wrap items-center gap-2">

            <button type="button"
                    class="rounded-lg px-4 py-2 text-sm font-medium text-gray-700 hover:text-gray-900 hover:bg-gray-100 border border-gray-300">
              Save draft
            </button>
            <button id="sendAllBtn" type="submit"
                    class="inline-flex items-center gap-2 rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-700 focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-2 disabled:opacity-60">
              <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M5 13l4 4L19 7"/>
              </svg>
              Send to all
            </button>
          </div>
        </div>
      </form>
    </div>

    <!-- Inline helpers -->
    <p class="mt-3 text-xs text-gray-500">
      Tip: Keep paragraphs short, add one clear CTA, and avoid spammy words (“free!!!”, “act now”, all caps).
    </p>
  </div>
</div>

<script>
  (function () {
    const subject = document.getElementById('emailSubject');
    const preheader = document.getElementById('preheader');
    const body = document.getElementById('emailBody');
    const live = document.getElementById('livePreview');
    const subjectCounter = document.getElementById('subjectCounter');
    const preheaderCounter = document.getElementById('preheaderCounter');
    const bodyCounter = document.getElementById('bodyCounter');
    const clearBtn = document.getElementById('clearBodyBtn');
    const sendTestBtn = document.getElementById('sendTestBtn');
    const testEmail = document.getElementById('testEmail');
    const form = document.getElementById('emailForm');
    const sendAllBtn = document.getElementById('sendAllBtn');

    function updateCounters() {
      subjectCounter.textContent = `${subject.value.length}/${subject.maxLength}`;
      preheaderCounter.textContent = `${preheader.value.length}/${preheader.maxLength}`;
      bodyCounter.textContent = `${body.value.length} chars`;
    }

    function updatePreview() {
      const text = body.value.trim();
      live.textContent = '';
      if (!text) {
        live.innerHTML = '<span class="text-gray-400">Start typing to preview…</span>';
        return;
      }
      // Simple formatting: convert double newlines to paragraph spacing
      const formatted = text.replace(/\n{2,}/g, '\n\n');
      live.textContent = formatted;
    }

    ['input', 'keyup', 'change'].forEach(evt => {
      subject.addEventListener(evt, updateCounters);
      preheader.addEventListener(evt, updateCounters);
      body.addEventListener(evt, () => { updateCounters(); updatePreview(); });
    });

    clearBtn.addEventListener('click', () => {
      body.value = '';
      updateCounters();
      updatePreview();
      body.focus();
    });

    // Fake "send test" UX hook (submit separately if you wire a route)
    sendTestBtn.addEventListener('click', () => {
      const email = (testEmail.value || '').trim();
      if (!email) {
        alert('Enter a test email address first.');
        testEmail.focus();
        return;
      }
      // You can replace this alert with a fetch() to your test-send route.
      alert(`A test email would be sent to: ${email}`);
    });

    // Disable submit while submitting to prevent double sends
    form.addEventListener('submit', () => {
      sendAllBtn.disabled = true;
      sendAllBtn.classList.add('cursor-not-allowed');
    });

    // Init
    updateCounters();
    updatePreview();
  })();
</script>
