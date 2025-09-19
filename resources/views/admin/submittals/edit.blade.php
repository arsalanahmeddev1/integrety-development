@extends(Auth::user()->hasRole('Admin') ? 'layouts.admin.app' : (Auth::user()->hasRole('Electrician') ? 'layouts.electrician.app' : 'layouts.user.app'))
@section('title', $page_title)

@push('css')
    <style>
        /* .submittal-container {
            background: linear-gradient(to right, rgb(169 169 169), rgb(48 47 47)) !important;
            min-height: 100vh;
            padding: 20px 0;
        } */

        .submittal-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            overflow: hidden;
            margin-bottom: 20px;
        }

        .submittal-header {
            background: linear-gradient(to right, rgb(169 169 169), rgb(48 47 47)) !important;
            color: white;
            padding: 25px;
            text-align: center;
            position: relative;
        }

        .submittal-title {
            font-size: 2rem;
            font-weight: 600;
            margin: 0;
            margin-bottom: 10px;
        }

        .submittal-subtitle {
            font-size: 1rem;
            opacity: 0.9;
            margin: 0;
        }

        .status-badge {
            display: inline-block;
            padding: 6px 15px;
            border-radius: 20px;
            font-weight: 600;
            font-size: 0.8rem;
            text-transform: uppercase;
            margin-top: 15px;
        }

        .status-pending {
            background: #ffc107;
            color: #000;
        }

        .status-sent {
            background: #17a2b8;
            color: #fff;
        }

        .status-approved {
            background: #28a745;
            color: #fff;
        }

        .status-revise_resubmit {
            background: #fd7e14;
            color: #fff;
        }

        .status-rejected {
            background: #dc3545;
            color: #fff;
        }

        .section-card {
            background: white;
            border-radius: 10px;
            padding: 20px;
            margin-bottom: 20px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            border-left: 4px solid #a9a9a9;
        }

        .section-title {
            font-size: 1.2rem;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 15px;
            display: flex;
            align-items: center;
        }

        .section-title i {
            margin-right: 8px;
            color: #a9a9a9;
            font-size: 1.1rem;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-label {
            font-weight: 500;
            color: #495057;
            margin-bottom: 5px;
            display: block;
            font-size: 0.9rem;
        }

        .form-control {
            border: 1px solid #ddd;
            border-radius: 6px;
            padding: 10px 12px;
            font-size: 0.9rem;
            transition: all 0.3s ease;
            background: #f8f9fa;
        }

        .form-control:focus {
            border-color: #a9a9a9;
            box-shadow: 0 0 0 0.2rem rgba(169, 169, 169, 0.15);
            background: white;
            outline: none;
        }

        .btn {
            border: none;
            border-radius: 6px;
            padding: 10px 20px;
            font-weight: 500;
            font-size: 0.9rem;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
            cursor: pointer;
            text-decoration: none;
            display: inline-block;
            text-align: center;
        }

        .btn-primary {
            background: linear-gradient(to right, rgb(169 169 169), rgb(48 47 47)) !important;
            color: white;
        }

        .btn-primary:hover {
            transform: translateY(-1px);
            box-shadow: 0 4px 12px rgba(169, 169, 169, 0.3);
            color: white;
            text-decoration: none;
        }

        .btn-success {
            background: #28a745;
            color: white;
        }

        .btn-success:hover {
            background: #218838;
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }

        .btn-warning {
            background: #ffc107;
            color: #000;
        }

        .btn-warning:hover {
            background: #e0a800;
            transform: translateY(-1px);
            color: #000;
            text-decoration: none;
        }

        .btn-info {
            background: #17a2b8;
            color: white;
        }

        .btn-info:hover {
            background: #138496;
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }

        .btn-secondary {
            background: #6c757d;
            color: white;
        }

        .btn-secondary:hover {
            background: #5a6268;
            transform: translateY(-1px);
            color: white;
            text-decoration: none;
        }

        .section-item {
            background: #f8f9fa;
            border-radius: 8px;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid #e9ecef;
        }

        .timeline-item {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 12px 15px;
            margin-bottom: 8px;
            border-left: 3px solid #a9a9a9;
        }

        .timeline-event {
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 3px;
            font-size: 0.9rem;
        }

        .timeline-time {
            color: #6c757d;
            font-size: 0.8rem;
        }

        .timeline-message {
            color: #495057;
            margin-top: 5px;
            font-style: italic;
            font-size: 0.85rem;
        }

        .file-list {
            background: #f8f9fa;
            border-radius: 6px;
            padding: 10px;
            margin-top: 10px;
        }

        .file-item {
            display: flex;
            align-items: center;
            padding: 8px;
            background: white;
            border-radius: 4px;
            margin-bottom: 5px;
            font-size: 0.85rem;
        }

        .file-item:last-child {
            margin-bottom: 0;
        }

        .file-icon {
            color: #dc3545;
            margin-right: 8px;
        }

        .file-name {
            flex: 1;
            font-weight: 500;
            color: #2c3e50;
        }

        .file-date {
            color: #6c757d;
            font-size: 0.8rem;
        }

        .back-btn {
            position: absolute;
            top: 15px;
            left: 15px;
            background: rgba(255, 255, 255, 0.2);
            color: white;
            border: 1px solid rgba(255, 255, 255, 0.3);
            border-radius: 20px;
            padding: 8px 15px;
            text-decoration: none;
            font-weight: 500;
            font-size: 0.85rem;
            transition: all 0.3s ease;
        }

        .back-btn:hover {
            background: rgba(255, 255, 255, 0.3);
            color: white;
            text-decoration: none;
        }

        .checkbox-custom {
            display: flex;
            align-items: center;
            margin-top: 10px;
        }

        .checkbox-custom input[type="checkbox"] {
            margin-right: 8px;
            transform: scale(1.1);
        }

        .checkbox-custom label {
            margin: 0;
            font-weight: 500;
            color: #495057;
            font-size: 0.9rem;
        }

        .permission-notice {
            background: #d1ecf1;
            border: 1px solid #bee5eb;
            border-radius: 6px;
            padding: 12px;
            margin-bottom: 15px;
            color: #0c5460;
            font-size: 0.85rem;
        }

        .permission-notice i {
            margin-right: 5px;
            color: #17a2b8;
        }

        .readonly-field {
            background: #e9ecef !important;
            color: #6c757d;
            cursor: not-allowed;
        }

        @media (max-width: 768px) {
            .submittal-title {
                font-size: 1.5rem;
            }

            .section-card {
                padding: 15px;
            }

            .btn {
                width: 100%;
                margin-bottom: 10px;
            }
        }
    </style>
@endpush

@section('content')
	<section class="content"> 
		<div class="col-12">
			<div class="submittal-card">
				<!-- Header Section -->
				<div class="submittal-header">
					<a href="{{ route('submittal.index') }}" class="back-btn">
						<i class="fa fa-arrow-left"></i> Back
					</a>
					<h1 class="submittal-title">{{ $submittal->title }}</h1>
					<p class="submittal-subtitle">Project: {{ optional($submittal->project)->name ?? 'N/A' }}</p>
					<span class="status-badge status-{{ $submittal->status }}">
						{{ ucfirst(str_replace('_', ' ', $submittal->status)) }}
					</span>
				</div>

				<div class="row p-3">
					<!-- Left Column - Main Content -->
					<div class="col-lg-8">
						@if (Auth::user()->hasRole('User'))
							<div class="permission-notice">
								<i class="fa fa-info-circle"></i>
								<strong>User Access:</strong> You can view submittal information. Contact your administrator for
								any changes.
							</div>
						@elseif(Auth::user()->hasRole('Electrician'))
							<div class="permission-notice">
								<i class="fa fa-info-circle"></i>
								<strong>Electrician Access:</strong> You can manage sections and upload files. Status changes
								require admin approval.
							</div>
						@endif

						<!-- Sections Management -->
						<div class="section-card">
							<h3 class="section-title">
								<i class="fa fa-list-alt"></i>
								Submittal Sections
							</h3>
							<form method="POST" action="{{ route('submittal.breakout', $submittal->id) }}">
								@csrf
								<div id="sections-wrapper">
									@foreach ($submittal->sections as $idx => $section)
										<div class="section-item">
											<div class="row">
												<div class="col-md-3">
													<label class="form-label">Spec Section</label>
													<input name="sections[{{ $idx }}][spec_section]"
														class="form-control {{ Auth::user()->hasRole('User') ? 'readonly-field' : '' }}"
														value="{{ $section->spec_section }}" placeholder="e.g., 26 05 00"
														{{ Auth::user()->hasRole('User') ? 'readonly' : '' }} />
												</div>
												<div class="col-md-4">
													<label class="form-label">Title</label>
													<input name="sections[{{ $idx }}][title]"
														class="form-control {{ Auth::user()->hasRole('User') ? 'readonly-field' : '' }}"
														value="{{ $section->title }}" placeholder="Section title"
														{{ Auth::user()->hasRole('User') ? 'readonly' : '' }} />
												</div>
												<div class="col-md-3">
													<label class="form-label">Manufacturer</label>
													<input name="sections[{{ $idx }}][manufacturer]"
														class="form-control {{ Auth::user()->hasRole('User') ? 'readonly-field' : '' }}"
														value="{{ $section->manufacturer }}" placeholder="Manufacturer name"
														{{ Auth::user()->hasRole('User') ? 'readonly' : '' }} />
												</div>
												<div class="col-md-2">
													<label class="form-label">Type</label>
													<input name="sections[{{ $idx }}][product_type]"
														class="form-control {{ Auth::user()->hasRole('User') ? 'readonly-field' : '' }}"
														value="{{ $section->product_type }}" placeholder="Product type"
														{{ Auth::user()->hasRole('User') ? 'readonly' : '' }} />
												</div>
											</div>
											<div class="checkbox-custom">
												<input type="checkbox" name="sections[{{ $idx }}][included]"
													value="1" id="included_{{ $idx }}"
													{{ $section->included ? 'checked' : '' }}
													{{ Auth::user()->hasRole('User') ? 'disabled' : '' }} />
												<label for="included_{{ $idx }}">Include in submittal</label>
											</div>
										</div>
									@endforeach
								</div>
								@if (!Auth::user()->hasRole('User'))
									<button class="btn btn-primary" type="submit">
										<i class="fa fa-save"></i> Save Sections
									</button>
								@endif
							</form>
						</div>

						<!-- Status Management -->
						<div class="section-card">
							<h3 class="section-title">
								<i class="fa fa-flag"></i>
								Status Management
							</h3>
							@if (Auth::user()->hasRole('Admin'))
								<form method="POST" action="{{ route('submittal.status', $submittal->id) }}">
									@csrf
									<div class="row">
										<div class="col-md-4">
											<label class="form-label">Status</label>
											<select class="form-control" name="status">
												@foreach (['pending', 'sent', 'approved', 'revise_resubmit', 'rejected'] as $s)
													<option value="{{ $s }}"
														{{ $submittal->status === $s ? 'selected' : '' }}>
														{{ ucfirst(str_replace('_', ' ', $s)) }}
													</option>
												@endforeach
											</select>
										</div>
										<div class="col-md-6">
											<label class="form-label">Comment (Optional)</label>
											<input class="form-control" name="comment"
												placeholder="Add a comment about this status change..." />
										</div>
										<div class="col-md-2">
											<label class="form-label">&nbsp;</label>
											<button class="btn btn-warning w-100" type="submit">
												<i class="fa fa-edit"></i> Update
											</button>
										</div>
									</div>
								</form>
							@else
								<div class="row">
									<div class="col-md-6">
										<label class="form-label">Current Status</label>
										<input class="form-control readonly-field"
											value="{{ ucfirst(str_replace('_', ' ', $submittal->status)) }}" readonly />
									</div>
									<div class="col-md-6">
										<label class="form-label">Last Updated</label>
										<input class="form-control readonly-field"
											value="{{ $submittal->updated_at->format('M d, Y H:i') }}" readonly />
									</div>
								</div>
								@if (Auth::user()->hasRole('Electrician'))
									<div class="mt-2">
										<small class="text-muted">
											<i class="fa fa-info-circle"></i>
											Status changes require admin approval.
										</small>
									</div>
								@endif
							@endif
						</div>

						<!-- Vendor Management (Admin Only) -->
						@if (Auth::user()->hasRole('Admin'))
							<div class="section-card">
								<h3 class="section-title">
									<i class="fa fa-handshake-o"></i>
									Vendor Management
								</h3>

								<!-- Set Reminder -->
								<form class="mb-3" method="POST" action="{{ route('submittal.reminder', $submittal->id) }}">
									@csrf
									<div class="row">
										<div class="col-md-8">
											<label class="form-label">Set Reminder</label>
											<input type="datetime-local" name="remind_at" class="form-control"
												value="{{ $submittal->remind_at ? $submittal->remind_at->format('Y-m-d\TH:i') : '' }}" />
										</div>
										<div class="col-md-4">
											<label class="form-label">&nbsp;</label>
											<button class="btn btn-info w-100">
												<i class="fa fa-bell"></i> Set Reminder
											</button>
										</div>
									</div>
								</form>

								<!-- Mark Received -->
								<form class="mb-3" method="POST"
									action="{{ route('submittal.received', $submittal->id) }}" enctype="multipart/form-data">
									@csrf
									<div class="row">
										<div class="col-md-5">
											<label class="form-label">Received File</label>
											<input type="file" name="received_file" class="form-control" />
										</div>
										<div class="col-md-5">
											<label class="form-label">Comment</label>
											<input type="text" name="comment" class="form-control"
												placeholder="Add a comment..." />
										</div>
										<div class="col-md-2">
											<label class="form-label">&nbsp;</label>
											<button class="btn btn-primary w-100">
												<i class="fa fa-check"></i> Mark Received
											</button>
										</div>
									</div>
								</form>

								<!-- Send to Vendor -->
								<form class="mb-3" method="POST"
									action="{{ route('submittal.send-vendor', $submittal->id) }}">
									@csrf
									<div class="row">
										<div class="col-md-4">
											<label class="form-label">Vendor Email</label>
											<input type="email" name="vendor_email" class="form-control"
												placeholder="vendor@example.com" value="{{ $submittal->vendor_email }}" />
										</div>
										<div class="col-md-6">
											<label class="form-label">Email Body (Optional)</label>
											<input type="text" name="body" class="form-control"
												placeholder="Custom message for vendor..." />
										</div>
										<div class="col-md-2">
											<label class="form-label">&nbsp;</label>
											<button class="btn btn-warning w-100">
												<i class="fa fa-paper-plane"></i> Send
											</button>
										</div>
									</div>
								</form>

								<!-- Vendor Returned -->
								<form class="mb-3" method="POST"
									action="{{ route('submittal.vendor-returned', $submittal->id) }}"
									enctype="multipart/form-data">
									@csrf
									<div class="row">
										<div class="col-md-5">
											<label class="form-label">Returned File</label>
											<input type="file" name="vendor_file" class="form-control" />
										</div>
										<div class="col-md-5">
											<label class="form-label">Comment</label>
											<input type="text" name="comment" class="form-control"
												placeholder="Add a comment..." />
										</div>
										<div class="col-md-2">
											<label class="form-label">&nbsp;</label>
											<button class="btn btn-success w-100">
												<i class="fa fa-undo"></i> Returned
											</button>
										</div>
									</div>
								</form>

								<!-- Log Comments -->
								<form method="POST" action="{{ route('submittal.extract-comments', $submittal->id) }}">
									@csrf
									<div class="row">
										<div class="col-md-10">
											<label class="form-label">Extracted Comments</label>
											<input type="text" name="comments" class="form-control"
												placeholder="Paste or enter extracted comments from vendor..." />
										</div>
										<div class="col-md-2">
											<label class="form-label">&nbsp;</label>
											<button class="btn btn-info w-100">
												<i class="fa fa-comment"></i> Log
											</button>
										</div>
									</div>
								</form>
							</div>
						@endif
					</div>

					<!-- Right Column - Sidebar -->
					<div class="col-lg-4">
						<!-- Upload Specs -->
						@if (!Auth::user()->hasRole('User'))
							<div class="section-card">
								<h3 class="section-title">
									<i class="fa fa-upload"></i>
									Upload Specifications
								</h3>
								<form method="POST" action="{{ route('submittal.upload-spec', $submittal->id) }}"
									enctype="multipart/form-data">
									@csrf
									<div class="form-group">
										<label class="form-label">Select File</label>
										<input type="file" name="spec_file" class="form-control" required />
									</div>
									<button class="btn btn-primary w-100" type="submit">
										<i class="fa fa-upload"></i> Upload File
									</button>
								</form>

								@if ($specs->count() > 0)
									<div class="file-list">
										<h6 class="mb-2">Uploaded Files</h6>
										@foreach ($specs as $s)
											<div class="file-item">
												<i class="fa fa-file-pdf-o file-icon"></i>
												<div class="file-name">{{ $s->original_filename }}</div>
												<div class="file-date">{{ $s->created_at->format('M d, Y') }}</div>
											</div>
										@endforeach
									</div>
								@endif
							</div>
						@endif

						<!-- Send Email (Admin Only) -->
						@if (Auth::user()->hasRole('Admin'))
							<div class="section-card">
								<h3 class="section-title">
									<i class="fa fa-envelope"></i>
									Send Email
								</h3>
								<form method="POST" action="{{ route('submittal.send-email', $submittal->id) }}">
									@csrf
									<div class="form-group">
										<label class="form-label">Recipient Email</label>
										<input class="form-control" type="email" name="to_email"
											placeholder="recipient@example.com" required />
									</div>
									<button class="btn btn-success w-100 mb-2" type="submit">
										<i class="fa fa-send"></i> Send Email
									</button>
									<a class="btn btn-info w-100" href="{{ route('submittal.export-pdf', $submittal->id) }}">
										<i class="fa fa-download"></i> Download PDF
									</a>
								</form>
							</div>
						@else
							<!-- Download PDF for Non-Admin -->
							<div class="section-card">
								<h3 class="section-title">
									<i class="fa fa-download"></i>
									Export Options
								</h3>
								<a class="btn btn-info w-100" href="{{ route('submittal.export-pdf', $submittal->id) }}">
									<i class="fa fa-download"></i> Download PDF
								</a>
							</div>
						@endif

						<!-- Timeline -->
						<div class="section-card">
							<h3 class="section-title">
								<i class="fa fa-history"></i>
								Activity Timeline
							</h3>
							<div style="max-height: 300px; overflow-y: auto;">
								@foreach ($submittal->timelineEvents()->orderByDesc('created_at')->get() as $e)
									<div class="timeline-item">
										<div class="timeline-event">
											{{ ucfirst(str_replace('_', ' ', $e->event_type)) }}
										</div>
										<div class="timeline-time">
											{{ $e->created_at->format('M d, Y H:i') }}
										</div>
										@if ($e->message)
											<div class="timeline-message">{{ $e->message }}</div>
										@endif
									</div>
								@endforeach
							</div>
						</div>
					</div>
				</div>
			</div>
		</div> 
	</section>
@endsection
