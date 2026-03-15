<div class="chatbot-function-details">
    <h4 class="mb-3 text-primary">{{ $function->getName() }}</h4>

    <p class="fs-6">{{ $function->getDescription() }}</p>

    @if(!empty($function->getPromptExamples()))
        <h5 class="mt-4 mb-2 border-bottom pb-2 fs-6 fw-bold">Try saying:</h5>
        <ul class="list-unstyled mb-4">
            @foreach($function->getPromptExamples() as $example)
                <li class="mb-2 text-muted">
                    💬 &quot;<em>{{ $example }}</em>&quot;
                </li>
            @endforeach
        </ul>
    @endif

    @if(!empty($function->getParameters()))
        <h5 class="mt-4 mb-2 border-bottom pb-2 fs-6 fw-bold">Required Details</h5>
        <div class="table-responsive">
            <table class="table table-sm table-bordered mb-0">
                <thead class="table-light">
                    <tr>
                        <th class="text-nowrap">Parameter</th>
                        <th>Type</th>
                        <th>Description</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($function->getParameters() as $paramName => $paramDetails)
                        <tr>
                            <td class="align-middle"><code>{{ $paramName }}</code></td>
                            <td class="align-middle">
                                <span class="badge bg-light text-dark border">{{ $paramDetails['type'] ?? 'mixed' }}</span>
                            </td>
                            <td class="align-middle text-muted small">
                                {{ $paramDetails['description'] ?? 'No description provided.' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @else
        <div class="alert alert-light mt-3 border text-muted small" role="alert">
            This function runs automatically without needing any extra details from your prompt.
        </div>
    @endif
</div>
