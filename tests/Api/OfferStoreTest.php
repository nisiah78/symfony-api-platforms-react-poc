<?php

	namespace App\Tests\Api;


	use ApiPlatform\Core\Bridge\Symfony\Bundle\Test\ApiTestCase;
	use App\Entity\Offer;
	use App\Entity\Partner;
	use App\Entity\Store;
	use Doctrine\Persistence\ObjectManager;
	use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;

	class OfferStoreTest extends ApiTestCase {
		/**
		 * @var \Symfony\Bundle\FrameworkBundle\KernelBrowser
		 */
		private $client;

		private $token;

		/**
		 * @var \Doctrine\ORM\EntityManager
		 */
		private $entityManager;


		public function setUp(): void {
			$kernel =self::bootKernel();
			$this->entityManager = $kernel->getContainer()
			                              ->get('doctrine')
			                              ->getManager();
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
		public function testCreateOffer() {

			$this->getToken();

			$offer = $this->entityManager->getRepository( Offer::class )->findOneBy( [ "name" => "Offer test" ] );


			$this->client->request( 'POST', '/api/offers', [
					'headers' => [
						'Content-Type'  => 'application/json',
						'accept'        => 'application/json',
						'authorization' => 'Bearer ' . $this->token
					],
					"json"    => [
						"name"           => "Offer test",
						"description"    => "offer description",
					]
				]
			);

			if($offer instanceof Offer){
			$this->assertResponseStatusCodeSame( 422, $this->client->getResponse()->getStatusCode() );
			}else{
				$this->assertResponseStatusCodeSame( 201, $this->client->getResponse()->getStatusCode() );

			}
		}

		/**
		 *
		 */
		public function testJoinOfferToPartner() {

			$this->getToken();
			$partner = $this->entityManager->getRepository( Partner::class )->findOneBy( [ "id" => 3 ] );
			if ( $partner instanceof Partner ) {

				$this->client->request( 'PATCH', '/api/offers/3', [
						'headers' => [
							'Content-Type'  => 'application/merge-patch+json',
							'accept'        => 'application/json',
							'authorization' => 'Bearer ' . $this->token
						],
						"json"    => [
							"partner" => "/api/partners/3",

						]
					]
				);
				$this->assertResponseStatusCodeSame( 200, $this->client->getResponse()->getStatusCode() );
			}
		}

		/**
		 *
		 */
		public function testCreateStores() {

			$this->getToken();
			$this->client->request( 'POST', '/api/stores', [
					'headers' => [
						'Content-Type'  => 'application/json',
						'accept'        => 'application/json',
						'authorization' => 'Bearer ' . $this->token
					],
					"json"    => [
						"name"           => "washi stores",
						"addresse"    => "Antananarive somewhere test case",
					]
				]
			);
			$this->assertResponseStatusCodeSame( 201, $this->client->getResponse()->getStatusCode() );

		}

		/**
		 *
		 */
		public function testJoinOfferToStore() {

			$this->getToken();
			$partner = $this->entityManager->getRepository( Store::class )->findOneBy( [ "id" => 1 ] );
			if ( $partner instanceof Partner ) {

				$this->client->request( 'PATCH', '/api/offers/1', [
						'headers' => [
							'Content-Type'  => 'application/merge-patch+json',
							'accept'        => 'application/json',
							'authorization' => 'Bearer ' . $this->token
						],
						"json"    => [
							"offers" => "/api/offers/1",

						]
					]
				);
				$this->assertResponseStatusCodeSame( 200, $this->client->getResponse()->getStatusCode() );
			}
		}

	}