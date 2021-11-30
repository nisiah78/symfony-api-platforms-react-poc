<?php

	namespace App\Entity;

	use ApiPlatform\Core\Annotation\ApiResource;
	use ApiPlatform\Core\Annotation\ApiSubresource;
	use App\Repository\OfferRepository;
	use Doctrine\Common\Collections\ArrayCollection;
	use Doctrine\Common\Collections\Collection;
	use Doctrine\ORM\Mapping as ORM;
	use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
	use Symfony\Component\Serializer\Annotation\Groups;
	use Symfony\Component\Validator\Constraints as Assert;


	/**
	 * @ApiResource(
	 *     normalizationContext={"groups"={"offer:read"},"enable_max_depth"=true},
	 *     denormalizationContext={"groups"={"offer:write"},"enable_max_depth"=true},
	 *       attributes={"force_eager"=false}
	 *
	 * )
	 * @UniqueEntity("name", message="Offer name already exist")
	 *
	 * @ORM\Entity(repositoryClass=OfferRepository::class)
	 * @ORM\Table
	 */
	class Offer {
		/**
		 * @ORM\Id
		 * @ORM\GeneratedValue
		 * @ORM\Column(type="integer")
		 * @Groups({"offer:read","offer:write","partner:read","partner:write","store:read","store:write"})
		 */
		private $id;

		/**
		 * @ORM\Column(type="string", length=255, unique=true)
		 * @Assert\NotBlank(message="Offer name can not be null")
		 * @Groups({"offer:read","offer:write","partner:write","partner:read","store:read","store:write"})
		 */
		private $name;

		/**
		 * @ORM\Column(type="string", length=255)
		 * @Assert\NotBlank(message="Offer description can not be null!")
		 * @Groups({"offer:read","offer:write","partner:write","partner:read","store:read","store:write"})
		 */
		private $description;

		/**
		 * @var \DateTime
		 *
		 * @ORM\Column(type="datetime")
		 *  @Assert\NotBlank()
		 * @Assert\DateTime()
		 * @Groups({"offer:read","offer:write","partner:write","partner:read","store:read","store:write"})
		 *
		 * assert DateTime() was mean to be on test so Date() is enough
		 */
		private $createDatetime;

		/**
		 * @ORM\Column(type="datetime", nullable=true)
		 * @Groups({"offer:read","offer:write","partner:write","store:read","store:write"})
		 */
		private $updateDatetime;


		/**
		 *
		 *  @var Partner
		 *
		 * @ORM\ManyToOne(targetEntity=Partner::class, inversedBy="offers",cascade={"persist"} )
		 *  @Assert\Valid
		 * @ORM\JoinColumn(name="partner_id",nullable=true)
		 * @Groups({"offer:write","offer:read","partner:write","partner:read"})
		 */
		private $partner;

		/**
		 * @var ArrayCollection
		 * @ORM\ManyToMany(targetEntity=Store::class, mappedBy="offers",cascade={"persist"} )
		 * @Groups({"offer:read","offer:write","partner:read"})

		 */
		private $stores;


		public function __construct() {
			$this->stores = new ArrayCollection();
		}

		public function getId(): ?int {
			return $this->id;
		}

		public function getName(): ?string {
			return $this->name;
		}

		public function setName( string $name ): self {
			$this->name = $name;

			return $this;
		}

		public function getDescription(): ?string {
			return $this->description;
		}

		public function setDescription( string $description ): self {
			$this->description = $description;

			return $this;
		}

		public function getCreateDatetime(): ?\DateTime {
			return $this->createDatetime;
		}

		public function setCreateDatetime( \DateTime $create_datetime ): self {
			$this->createDatetime = $create_datetime;

			return $this;
		}

		public function getUpdateDatetime(): ?\DateTime {
			return $this->updateDatetime;
		}

		public function setUpdateDatetime( ?\DateTime $update_datetime ): self {
			$this->updateDatetime = $update_datetime;

			return $this;
		}

		/**
		 * @return Collection
		 */
		public function getStores(): Collection {
			return $this->stores;
		}

		public function addStore( Store $store ): self {
			if ( ! $this->stores->contains( $store ) ) {
				$this->stores->add( $store );
			}

			return $this;
		}

		public function removeStore( Store $store ): self {
			if ( $this->stores->contains( $store ) ) {
				$this->stores->remove( $store );
			}

			return $this;
		}

		/**
		 * @param Partner $partner
		 *
		 * @return $this
		 */
		public function setPartner(Partner $partner ):self {
			$this->partner = $partner;
			return $this;
		}

		/**
		 * @return Partner
		 */
		public function getPartner():?Partner {
			return $this->partner;
		}
	}
