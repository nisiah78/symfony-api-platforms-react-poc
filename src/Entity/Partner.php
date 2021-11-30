<?php

namespace App\Entity;

use ApiPlatform\Core\Annotation\ApiResource;
use ApiPlatform\Core\Annotation\ApiSubresource;
use App\Repository\PartnerRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Annotation\Groups;
use Symfony\Component\Validator\Constraints as Assert;

/**
 * @ApiResource(
 *     normalizationContext={"groups"={"partner:read"}},
 *     denormalizationContext={"groups"={"partner:write"}}
 *     ),
 *   attributes={"force_eager"=false}
 * @ORM\Entity(repositoryClass=PartnerRepository::class)
 */
class Partner
{
    /**
     * @ORM\Id
     * @ORM\GeneratedValue
     * @ORM\Column(type="integer")
     * @Groups({"partner:read","partner:write","offer:write","offer:read"})
     */
    private $id;

    /**
     * @ORM\Column(type="string", length=155)
     * @Assert\NotBlank(message="Partner name can not be null")
     * @Groups({"partner:read","partner:write","offer:write"})
     */
    private $name;

    /**
     *  @var Collection|Offer[]
     *
     * @ORM\OneToMany(targetEntity=Offer::class, mappedBy="partner", orphanRemoval=true, cascade={"persist"})
     * @Groups({"partner:read","partner:write"})
     * @ApiSubresource()
     */
    private $offers;
    
    public function __construct()
    {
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
