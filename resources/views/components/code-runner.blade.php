{{-- resources/views/components/code-runner.blade.php --}}
{{-- Props: $defaultCode (string), $runnerId (string, optional untuk multiple runner di 1 halaman) --}}
@props(['defaultCode' => '#include <iostream>\nusing namespace std;\n\nint main() {\n    cout << "Hello, World!" << endl;\n    return 0;\n}', 'runnerId' => 'runner'])

@once
@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/theme/dracula.min.css">
<style>
  .code-runner-wrap {
    margin: 2rem 0;
    border-radius: 12px;
    overflow: hidden;
    border: 2px solid #ffd700;
    background: #1a1a2e;
    box-shadow: 0 4px 24px rgba(255,215,0,0.15);
  }
  .code-runner-header {
    background: #0f0f1a;
    padding: 10px 16px;
    display: flex;
    align-items: center;
    justify-content: space-between;
    border-bottom: 1px solid #333;
  }
  .code-runner-header .lang-badge {
    background: #ffd700;
    color: #111;
    font-size: 11px;
    font-weight: 700;
    padding: 2px 10px;
    border-radius: 20px;
    letter-spacing: 0.5px;
  }
  .code-runner-header .dots span {
    display: inline-block;
    width: 12px; height: 12px;
    border-radius: 50%;
    margin-right: 5px;
  }
  .code-runner-header .dots span:nth-child(1) { background: #ff5f57; }
  .code-runner-header .dots span:nth-child(2) { background: #febc2e; }
  .code-runner-header .dots span:nth-child(3) { background: #28c840; }
  .CodeMirror {
    height: 260px;
    font-size: 14px;
    font-family: 'Fira Code', 'Consolas', monospace;
  }
  .code-runner-actions {
    padding: 10px 16px;
    background: #0f0f1a;
    border-top: 1px solid #222;
    display: flex;
    align-items: center;
    gap: 10px;
  }
  .btn-run {
    background: linear-gradient(135deg, #ffd700, #ffaa00);
    color: #111;
    font-weight: 700;
    border: none;
    padding: 8px 22px;
    border-radius: 8px;
    cursor: pointer;
    font-size: 14px;
    display: flex;
    align-items: center;
    gap: 6px;
    transition: transform 0.1s, box-shadow 0.1s;
  }
  .btn-run:hover { transform: scale(1.03); box-shadow: 0 2px 10px rgba(255,215,0,0.4); }
  .btn-run:active { transform: scale(0.98); }
  .btn-run:disabled { opacity: 0.6; cursor: not-allowed; transform: none; }
  .spinner {
    display: none;
    width: 16px; height: 16px;
    border: 2px solid #111;
    border-top-color: transparent;
    border-radius: 50%;
    animation: spin 0.7s linear infinite;
  }
  @keyframes spin { to { transform: rotate(360deg); } }
  .output-panel {
    min-height: 90px;
    max-height: 220px;
    overflow-y: auto;
    background: #0d0d0d;
    color: #e2e8f0;
    font-family: 'Fira Code', 'Consolas', monospace;
    font-size: 13px;
    padding: 12px 16px;
    white-space: pre-wrap;
    word-break: break-word;
    border-top: 1px solid #222;
  }
  .output-panel.has-error { color: #ff7675; }
  .output-panel.empty { color: #555; font-style: italic; }
  .run-meta { font-size: 12px; color: #888; margin-left: auto; }
  .stdin-toggle {
    font-size: 12px;
    color: #ffd700;
    background: none;
    border: none;
    cursor: pointer;
    text-decoration: underline;
    padding: 0;
  }
  .stdin-wrap {
    display: none;
    padding: 8px 16px;
    background: #0f0f1a;
    border-top: 1px solid #222;
  }
  .stdin-wrap textarea {
    width: 100%;
    background: #1a1a2e;
    color: #e2e8f0;
    border: 1px solid #444;
    border-radius: 6px;
    padding: 8px;
    font-size: 13px;
    font-family: monospace;
    resize: none;
    height: 110px;
    overflow-y: auto;
    box-sizing: border-box;
  }
</style>
@endpush
@endonce

<div class="code-runner-wrap" id="{{ $runnerId }}-wrap">
  <div class="code-runner-header">
    <div class="dots">
      <span></span><span></span><span></span>
    </div>
    <span class="lang-badge">C++ / g++</span>
  </div>

  <textarea id="{{ $runnerId }}-editor" style="display:none;">{{ $defaultCode }}</textarea>

  <div class="stdin-wrap" id="{{ $runnerId }}-stdin-wrap">
    <label style="color:#aaa;font-size:12px;display:block;margin-bottom:4px;">Input (stdin):</label>
    <textarea id="{{ $runnerId }}-stdin" placeholder="Masukkan input program di sini..."></textarea>
  </div>

  <div class="code-runner-actions">
    <button class="btn-run" id="{{ $runnerId }}-btn" onclick="runCode('{{ $runnerId }}')">
      <div class="spinner" id="{{ $runnerId }}-spinner"></div>
      <span id="{{ $runnerId }}-btn-text">▶ Jalankan</span>
    </button>
    <button class="stdin-toggle" onclick="toggleStdin('{{ $runnerId }}')">+ Input</button>
    <span class="run-meta" id="{{ $runnerId }}-meta"></span>
  </div>

  <div class="output-panel empty" id="{{ $runnerId }}-output">Output akan muncul di sini...</div>
</div>

@once
@push('scripts')
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/codemirror.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/mode/clike/clike.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/codemirror/5.65.16/addon/edit/closebrackets.min.js"></script>
<script>
  // Map of editor instances
  window._cmEditors = window._cmEditors || {};

  document.addEventListener('DOMContentLoaded', function() {
    document.querySelectorAll('[id$="-editor"]').forEach(function(el) {
      var id = el.id.replace('-editor', '');
      window._cmEditors[id] = CodeMirror.fromTextArea(el, {
        mode: 'text/x-c++src',
        theme: 'dracula',
        lineNumbers: true,
        autoCloseBrackets: true,
        indentUnit: 4,
        tabSize: 4,
        indentWithTabs: false,
        lineWrapping: false,
      });
    });
  });

  function toggleStdin(id) {
    var wrap = document.getElementById(id + '-stdin-wrap');
    wrap.style.display = wrap.style.display === 'block' ? 'none' : 'block';
  }

  async function runCode(id) {
    var editor = window._cmEditors[id];
    var code   = editor ? editor.getValue() : document.getElementById(id + '-editor').value;
    var stdin  = (document.getElementById(id + '-stdin') || {}).value || '';
    var btn    = document.getElementById(id + '-btn');
    var spinner = document.getElementById(id + '-spinner');
    var btnText = document.getElementById(id + '-btn-text');
    var output  = document.getElementById(id + '-output');
    var meta    = document.getElementById(id + '-meta');

    btn.disabled = true;
    spinner.style.display = 'block';
    btnText.textContent = 'Menjalankan...';
    output.className = 'output-panel';
    output.textContent = 'Memproses kode...';
    meta.textContent = '';

    try {
      var t0 = Date.now();
      var resp = await fetch('{{ route("compiler.run") }}', {
        method: 'POST',
        headers: {
          'Content-Type': 'application/json',
          'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content'),
          'Accept': 'application/json',
        },
        body: JSON.stringify({ code: code, stdin: stdin }),
      });

      var data = await resp.json();
      var elapsed = ((Date.now() - t0) / 1000).toFixed(2);

      if (!resp.ok) {
        output.className = 'output-panel has-error';
        output.textContent = data.error || 'Terjadi kesalahan tidak diketahui.';
      } else if (data.error) {
        output.className = 'output-panel has-error';
        output.textContent = data.error;
      } else {
        var rawOutput = data.output || '';
        // Gunakan \r?\n agar kompatibel dengan Windows line ending dari textarea
        var stdinLines = stdin.trim() ? stdin.trim().split(/\r?\n/) : [];
        var stdinIdx = 0;
        var simulated = rawOutput;

        if (stdinLines.length > 0) {
          // Cek apakah prompt ada di baris terpisah (dengan \n setelah prompt)
          var outLines = rawOutput.split('\n');
          var hasLinePrompts = outLines.some(function(l) {
            return /:\s*$/.test(l.trimEnd()) && l.trim() !== '';
          });

          if (hasLinePrompts) {
            // Kasus A: prompt di baris terpisah (ada \n setelah setiap prompt)
            var result = [];
            for (var i = 0; i < outLines.length; i++) {
              var line = outLines[i];
              if (stdinIdx < stdinLines.length && /:\s*$/.test(line.trimEnd()) && line.trim()) {
                result.push(line.trimEnd() + stdinLines[stdinIdx++]);
              } else {
                result.push(line);
              }
            }
            simulated = result.join('\n').trimEnd();
          } else {
            // Kasus B: semua prompt dalam satu baris datar (cout tanpa \n)
            // Sisipkan nilai stdin setelah setiap ': ' yang diikuti teks lain
            simulated = rawOutput.replace(/: (?=[^\n])/g, function(match) {
              if (stdinIdx < stdinLines.length) {
                return ': ' + stdinLines[stdinIdx++] + '\n';
              }
              return match;
            }).trimEnd();
          }
        }

        if (data.stderr) simulated += (simulated ? '\n--- Error ---\n' : '') + data.stderr;
        if (!simulated.trim()) simulated = '(Program selesai tanpa output)';

        output.className = 'output-panel' + (data.exit_code !== 0 ? ' has-error' : '');
        output.textContent = simulated;
        var rt = data.run_time ? data.run_time.toFixed(3) + 's' : elapsed + 's';
        meta.textContent = 'Exit: ' + data.exit_code + ' | Waktu: ' + rt;
      }
    } catch(e) {
      output.className = 'output-panel has-error';
      output.textContent = 'Gagal terhubung ke kompiler: ' + e.message;
    } finally {
      btn.disabled = false;
      spinner.style.display = 'none';
      btnText.textContent = '▶ Jalankan';
    }
  }
</script>
@endpush
@endonce
