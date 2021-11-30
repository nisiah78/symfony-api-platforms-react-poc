<?php

	namespace App\Tests\Api;


	use ApiPlatform\Core\Bridge\Symfony\Bundle\Test\ApiTestCase;
	use App\Entity\Partner;
	use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

	class PartnerTest extends ApiTestCase {
		/**
		 * @var \Symfony\Bundle\FrameworkBundle\KernelBrowser
		 */
		private $client;

		private $token;

		public function setUp(): void {
			self::bootKernel();
		}

		/**
		 *
		 */
		public function getToken() {

			if ( $this->token && $this->token !== null ) {
				return $this->token;
			}
			self::ensureKernelShutdown();
			$this->client = static::createClient();
			$response     = $this->client->request( 'POST', $_ENV['PATH_AUTHENTICATE'], [
				"headers" => [ 'Content-Type' => 'application/json', "Accept" => "application/json" ],
				'json'    => [
					'username' => $_ENV['LOGIN_USER_TEST'],
					'password' => $_ENV['PWD_USER_TEST'],
				]
			] );

			$this->assertResponseIsSuccessful();
			$this->token = json_decode( $this->client->getResponse()->getContent(), true )['token'];
		}

		/**
		 *
		 */
		public function testCreatePartner() {

			$this->getToken();
			$this->client->request( 'POST', '/api/partners', [
					'headers' => [
						'Content-Type'  => 'application/json',
						'accept'        => 'application/json',
						'authorization' => 'Bearer ' . $this->token
					],
					"json"    => [
						"name" => "5asec partner number 2"
					]
				]
			);
			$this->assertResponseStatusCodeSame( 201, $this->client->getResponse()->getStatusCode() );

		}

		/**
		 *
		 */
		public function testUpdatePartner() {

			$this->getToken();
			$this->client->request( 'PATCH', '/api/partners/3', [
					'headers' => [
						'Content-Type'  => 'application/merge-patch+json',
						'accept'        => 'application/json',
						'authorization' => 'Bearer ' . $this->token
					],
					"json"    => [
						"name" => "5asec partner number 3",

					]
				]
			);
			$this->assertResponseStatusCodeSame( 200, $this->client->getResponse()->getStatusCode() );

		}
		/**
		 *
		 */
		public function testUpdateNotExistingPartner() {

			$this->getToken();
			$this->client->request( 'PATCH', '/api/partners/4521', [
					'headers' => [
						'Content-Type'  => 'application/merge-patch+json',
						'accept'        => 'application/json',
						'authorization' => 'Bearer ' . $this->token
					],
					"json"    => [
						"name" => "5asec partner number 3",

					]
				]
			);
			$this->assertResponseStatusCodeSame( 404, $this->client->getResponse()->getStatusCode() );

		}

		public function testListPartners() {
			$this->getToken();

			$response = $this->client->request( 'GET', '/api/partners', [
				'headers' => [
					'accept'        => 'application/json',
					'authorization' => 'Bearer ' . $this->token
				]
			] );

			$this->assertResponseIsSuccessful();
			$this->assertResponseStatusCodeSame( 200, $this->client->getResponse()->getStatusCode() );

		}
	}