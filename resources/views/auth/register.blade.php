<x-app>

	<div class="flex items-center justify-center min-h-screen">
		<div class="w-full max-w-lg p-8 space-y-6">
			<h2 class="text-2xl font-bold text-center">Login</h2>

			<div>
			<form action="/register" method="POST">
				@csrf
				<div class="space-y-6">
					<flux:field>
						<flux:label>Name</flux:label>
						<flux:input name="name"/>
						<flux:error name="name" />
					</flux:field>

					<flux:field>
						<flux:label>Email</flux:label>
						<flux:input name="email"/>
						<flux:error name="email" />
					</flux:field>

					<flux:field class="max-w-md" >
						<flux:label>Password</flux:label>
						<flux:input type="password" name="password"/>
						<flux:error name="password" />
					</flux:field>

					<flux:field>
						<flux:label>Confirm Password</flux:label>
						<flux:input type="password" name="password_confirmation"/>
						<flux:error name="password_confirmation" />
					</flux:field>
					
					<flux:button type="submit">Register</flux:button>
					
				</div>
			</form>
			</div>

			<div>
				<p class="text-sm text-center text-gray-500">
					Already have an account? <a href="/login" class="text-blue-500 hover:underline">Login</a>
				</p>
			</div>
		</div>
	</div>

</x-app>