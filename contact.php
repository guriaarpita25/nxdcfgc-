	<section id="request-service" class="py-14 md:py-20 bg-gray-50/10">
				<div class="container mx-auto px-4">
					<div class="text-center max-w-2xl mx-auto mb-10"><span
							class="inline-block px-4 py-1.5 rounded-full bg-primary-500/10 text-primary-500 font-secondary text-base font-semibold mb-4">Free
							Estimate</span>
						<h2 class="text-3xl md:text-4xl font-bold text-gray-800 mb-2">Request a <span
								class="text-primary-500">Free
								Quote</span></h2>
						<p class="text-muted-foreground">Tell us about your project and we'll get back to you within 24
							hours.</p>
					</div>
					<div class="max-w-4xl mx-auto">
						<div class="bg-card rounded-2xl border border-gray-200 shadow-lg p-6 md:p-8">
							<form class="space-y-5">
								<div class="grid sm:grid-cols-3 gap-4">
									<div class="space-y-1.5">
										<label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm"
											for="name">Full Name *</label>
										<input
											class="flex w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-base ring-offset-primary-500 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-0 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-11 focus:border-primary-500"
											id="name" placeholder="John Smith" value="">
									</div>
									<div class="space-y-1.5">
										<label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm"
											for="phone">Phone *</label>
										<input type="tel"
											class="flex w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-base ring-offset-primary-500 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-0 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-11 focus:border-primary-500"
											id="phone" placeholder="(555) 123-4567" value="">
									</div>
									<div class="space-y-1.5">
										<label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm"
											for="email">Email</label>
										<input type="email"
											class="flex w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-base ring-offset-primary-500 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-0 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-11 focus:border-primary-500"
											id="email" placeholder="john@example.com" value="">
									</div>
								</div>
								<div class="grid sm:grid-cols-2 gap-4">
									<div class="space-y-1.5">
										<label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm"
											for="address">Job Site Address *</label>
										<input
											class="flex w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-base ring-offset-primary-500 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-0 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-11 focus:border-primary-500"
											id="address" placeholder="123 Main St, City" value="">
									</div>
									<div class="space-y-1.5">
										<label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm"
											for="serviceType">Service Type *</label>
										<select aria-hidden="true" tabindex="-1"
											class="flex w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-base ring-offset-primary-500 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-0 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm h-11 focus:border-primary-500"
											id="serviceType">
											<option value="tree-cutting">Tree Cutting</option>
											<option value="waste-removal">Waste Removal</option>
											<option value="local-moving">Local Moving</option>
										</select>
									</div>
								</div>
								<div class="grid sm:grid-cols-2 gap-4">
									<div class="space-y-1.5"><label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm"
											for="description">Job Description *</label>
										<textarea
											class="flex w-full rounded-md border border-gray-200 bg-gray-50 px-3 py-2 text-base ring-offset-primary-500 file:border-0 file:bg-transparent file:text-sm file:font-medium file:text-foreground placeholder:text-gray-400 focus-visible:outline-none focus-visible:ring-0 disabled:cursor-not-allowed disabled:opacity-50 md:text-sm focus:border-primary-500 resize-none"
											id="description" placeholder="Describe what you need help with..."
											rows="3"></textarea>
									</div>
									<div class="space-y-1.5"><label
											class="font-medium peer-disabled:cursor-not-allowed peer-disabled:opacity-70 text-sm">Photos
											(Optional)</label>
										<div
											class="border-2 border-dashed border-gray-200 rounded-xl p-4 text-center cursor-pointer hover:border-primary hover:bg-primary-500/5 transition-all h-20.5 flex flex-col items-center justify-center">
											<input type="file" accept="image/*" multiple="" class="hidden"><svg
												xmlns="http://www.w3.org/2000/svg" width="24" height="24"
												viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
												stroke-linecap="round" stroke-linejoin="round"
												class="lucide lucide-upload w-5 h-5 text-muted-foreground mb-1">
												<path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
												<polyline points="17 8 12 3 7 8"></polyline>
												<line x1="12" x2="12" y1="3" y2="15"></line>
											</svg>
											<p class="text-xs text-muted-foreground">Click to upload · JPG, PNG (max
												5MB)</p>
										</div>
									</div>
								</div>
								<div class="flex items-center justify-between gap-4 pt-2">
									<p class="text-xs text-muted-foreground hidden sm:block">No spam, ever. We'll
										contact you about your request only.</p><button
										class="font-secondary inline-flex items-center justify-center gap-2 whitespace-nowrap font-semibold ring-offset-background transition-all duration-200 focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 disabled:pointer-events-none disabled:opacity-50 [&_svg]:pointer-events-none [&_svg]:size-4 [&_svg]:shrink-0 bg-secondary-800 text-white shadow-accent hover:shadow-lg hover:scale-105 active:scale-100 h-14 rounded-xl px-8 text-base w-full sm:w-auto min-w-50"
										type="submit">Get My Free Quote</button>
								</div>
							</form>
						</div>
					</div>
				</div>
			</section>