<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use ApiPlatform\Core\Annotation\ApiSubresource;
use App\Repository\StoreRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Bridge\Doctrine\Validator\Constraints\UniqueEntity;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
/**
 * @ApiResource(
 *      normalizationContext={"groups"={"store:read"},"enable_max_depth"=true},
 *     denormalizationContext={"groups"={"store:write"},"enable_max_depth"=true}
 *     ),
 *   attributes={"force_eager"=false}
 * )
 *
 * @UniqueEntity("name", message="Store name already exist")
 * @ORM\Entity(repositoryClass=StoreRepository::class)
 */
class Store
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     * @Groups({"offer:read","offer:write","store:read","store:write"})
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=255)
     * @Assert\NotBlank(message="Store name can not be null!")
     * @Groups({"offer:read","offer:write","store:read","store:write"})
     */
    private $name;

    /**
     * @ORM\Column(type="string", length=255)
     * @Assert\NotBlank(message="Store location can not be null !")
     * @Groups({"offer:read","offer:write","store:read","store:write"})
     */
    private $addresse;

	/**
	 * @var ArrayCollection
	 * @ORM\ManyToMany(targetEntity=Offer::class, inversedBy="stores" ,cascade={"persist"} )
	 * @ORM\JoinTable(
	 *  name="store_offer",
	 *  joinColumns={
	 *      @ORM\JoinColumn(name="store_id", referencedColumnName="id")
	 *  },
	 *  inverseJoinColumns={
	 *      @ORM\JoinColumn(name="offer_id", referencedColumnName="id")
	 *  }
	 * )
	 * @Groups({"store:read","store:write","partner:read","partner:write"})
	 *
	 */
	private $offers;


	public function __construct() {
		$this->offers = new ArrayCollection();
	}

	public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): self
    {
        $this->name = $name;

        return $this;
    }

    public function getAddresse(): ?string
    {
        return $this->addresse;
    }

    public function setAddresse(string $addresse): self
    {
        $this->addresse = $addresse;

        return $this;
    }

	public function addOffer(Offer $offer) : self{

		if(!$this->offers->contains($offer)){
			$this->offers->add($offer);
		}
		return $this;
	}

	public function setOffers(ArrayCollection $offers){
		$this->offers = $offers;
	}

	public function getOffers(): Collection{
		return $this->offers;
	}

	/**
	 * @param Offer $offer
	 * @return $this
	 */
	public function removeOffer(Offer $offer){

		if ($this->offers->contains($offer)) {
			$this->offers->removeElement($offer);
		}

		return $this;
	}
}
