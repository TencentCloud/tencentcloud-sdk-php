<?php
/*
 * Copyright (c) 2017-2025 Tencent. All Rights Reserved.
 *
 * Licensed under the Apache License, Version 2.0 (the "License");
 * you may not use this file except in compliance with the License.
 * You may obtain a copy of the License at
 *
 *    http://www.apache.org/licenses/LICENSE-2.0
 *
 * Unless required by applicable law or agreed to in writing, software
 * distributed under the License is distributed on an "AS IS" BASIS,
 * WITHOUT WARRANTIES OR CONDITIONS OF ANY KIND, either express or implied.
 * See the License for the specific language governing permissions and
 * limitations under the License.
 */
namespace TencentCloud\Tke\V20180525\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateImageCache请求参数结构体
 *
 * @method array getImages() 获取<p>用于制作镜像缓存的容器镜像列表</p>
 * @method void setImages(array $Images) 设置<p>用于制作镜像缓存的容器镜像列表</p>
 * @method string getSubnetId() 获取<p>实例所属子网 ID</p>
 * @method void setSubnetId(string $SubnetId) 设置<p>实例所属子网 ID</p>
 * @method string getVpcId() 获取<p>实例所属 VPC ID</p>
 * @method void setVpcId(string $VpcId) 设置<p>实例所属 VPC ID</p>
 * @method string getImageCacheName() 获取<p>镜像缓存名称</p>
 * @method void setImageCacheName(string $ImageCacheName) 设置<p>镜像缓存名称</p>
 * @method array getSecurityGroupIds() 获取<p>安全组 ID</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>安全组 ID</p>
 * @method array getImageRegistryCredentials() 获取<p>镜像仓库凭证数组</p>
 * @method void setImageRegistryCredentials(array $ImageRegistryCredentials) 设置<p>镜像仓库凭证数组</p>
 * @method string getExistedEipId() 获取<p>用来绑定容器实例的已有EIP</p>
 * @method void setExistedEipId(string $ExistedEipId) 设置<p>用来绑定容器实例的已有EIP</p>
 * @method boolean getAutoCreateEip() 获取<p>是否为容器实例自动创建EIP，默认为false。若传true，则此参数和ExistedEipIds互斥</p>
 * @method void setAutoCreateEip(boolean $AutoCreateEip) 设置<p>是否为容器实例自动创建EIP，默认为false。若传true，则此参数和ExistedEipIds互斥</p>
 * @method EipAttribute getAutoCreateEipAttribute() 获取<p>自动创建EIP的可选参数。若传此参数，则会自动创建EIP。<br>另外此参数和ExistedEipIds互斥</p>
 * @method void setAutoCreateEipAttribute(EipAttribute $AutoCreateEipAttribute) 设置<p>自动创建EIP的可选参数。若传此参数，则会自动创建EIP。<br>另外此参数和ExistedEipIds互斥</p>
 * @method integer getImageCacheSize() 获取<p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
 * @method void setImageCacheSize(integer $ImageCacheSize) 设置<p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
 * @method integer getRetentionDays() 获取<p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
 * @method void setRetentionDays(integer $RetentionDays) 设置<p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
 * @method array getRegistrySkipVerifyList() 获取<p>指定拉取镜像仓库的镜像时不校验证书。如[&quot;harbor.example.com&quot;]。</p>
 * @method void setRegistrySkipVerifyList(array $RegistrySkipVerifyList) 设置<p>指定拉取镜像仓库的镜像时不校验证书。如[&quot;harbor.example.com&quot;]。</p>
 * @method array getRegistryHttpEndPointList() 获取<p>指定拉取镜像仓库的镜像时使用 HTTP 协议。如[&quot;harbor.example.com&quot;]。</p>
 * @method void setRegistryHttpEndPointList(array $RegistryHttpEndPointList) 设置<p>指定拉取镜像仓库的镜像时使用 HTTP 协议。如[&quot;harbor.example.com&quot;]。</p>
 * @method string getResolveConfig() 获取<p>自定义制作镜像缓存过程中容器实例的宿主机上的 DNS。如：<br>&quot;nameserver 4.4.4.4\nnameserver 8.8.8.8&quot;</p>
 * @method void setResolveConfig(string $ResolveConfig) 设置<p>自定义制作镜像缓存过程中容器实例的宿主机上的 DNS。如：<br>&quot;nameserver 4.4.4.4\nnameserver 8.8.8.8&quot;</p>
 * @method array getTags() 获取<p>腾讯云标签</p>
 * @method void setTags(array $Tags) 设置<p>腾讯云标签</p>
 * @method ImageCacheSizeRange getImageCacheSizeRange() 获取<p>镜像缓存盘的动态容量区间</p>
 * @method void setImageCacheSizeRange(ImageCacheSizeRange $ImageCacheSizeRange) 设置<p>镜像缓存盘的动态容量区间</p>
 */
class CreateImageCacheRequest extends AbstractModel
{
    /**
     * @var array <p>用于制作镜像缓存的容器镜像列表</p>
     */
    public $Images;

    /**
     * @var string <p>实例所属子网 ID</p>
     */
    public $SubnetId;

    /**
     * @var string <p>实例所属 VPC ID</p>
     */
    public $VpcId;

    /**
     * @var string <p>镜像缓存名称</p>
     */
    public $ImageCacheName;

    /**
     * @var array <p>安全组 ID</p>
     */
    public $SecurityGroupIds;

    /**
     * @var array <p>镜像仓库凭证数组</p>
     */
    public $ImageRegistryCredentials;

    /**
     * @var string <p>用来绑定容器实例的已有EIP</p>
     */
    public $ExistedEipId;

    /**
     * @var boolean <p>是否为容器实例自动创建EIP，默认为false。若传true，则此参数和ExistedEipIds互斥</p>
     */
    public $AutoCreateEip;

    /**
     * @var EipAttribute <p>自动创建EIP的可选参数。若传此参数，则会自动创建EIP。<br>另外此参数和ExistedEipIds互斥</p>
     */
    public $AutoCreateEipAttribute;

    /**
     * @var integer <p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
     */
    public $ImageCacheSize;

    /**
     * @var integer <p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
     */
    public $RetentionDays;

    /**
     * @var array <p>指定拉取镜像仓库的镜像时不校验证书。如[&quot;harbor.example.com&quot;]。</p>
     */
    public $RegistrySkipVerifyList;

    /**
     * @var array <p>指定拉取镜像仓库的镜像时使用 HTTP 协议。如[&quot;harbor.example.com&quot;]。</p>
     */
    public $RegistryHttpEndPointList;

    /**
     * @var string <p>自定义制作镜像缓存过程中容器实例的宿主机上的 DNS。如：<br>&quot;nameserver 4.4.4.4\nnameserver 8.8.8.8&quot;</p>
     */
    public $ResolveConfig;

    /**
     * @var array <p>腾讯云标签</p>
     */
    public $Tags;

    /**
     * @var ImageCacheSizeRange <p>镜像缓存盘的动态容量区间</p>
     */
    public $ImageCacheSizeRange;

    /**
     * @param array $Images <p>用于制作镜像缓存的容器镜像列表</p>
     * @param string $SubnetId <p>实例所属子网 ID</p>
     * @param string $VpcId <p>实例所属 VPC ID</p>
     * @param string $ImageCacheName <p>镜像缓存名称</p>
     * @param array $SecurityGroupIds <p>安全组 ID</p>
     * @param array $ImageRegistryCredentials <p>镜像仓库凭证数组</p>
     * @param string $ExistedEipId <p>用来绑定容器实例的已有EIP</p>
     * @param boolean $AutoCreateEip <p>是否为容器实例自动创建EIP，默认为false。若传true，则此参数和ExistedEipIds互斥</p>
     * @param EipAttribute $AutoCreateEipAttribute <p>自动创建EIP的可选参数。若传此参数，则会自动创建EIP。<br>另外此参数和ExistedEipIds互斥</p>
     * @param integer $ImageCacheSize <p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
     * @param integer $RetentionDays <p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
     * @param array $RegistrySkipVerifyList <p>指定拉取镜像仓库的镜像时不校验证书。如[&quot;harbor.example.com&quot;]。</p>
     * @param array $RegistryHttpEndPointList <p>指定拉取镜像仓库的镜像时使用 HTTP 协议。如[&quot;harbor.example.com&quot;]。</p>
     * @param string $ResolveConfig <p>自定义制作镜像缓存过程中容器实例的宿主机上的 DNS。如：<br>&quot;nameserver 4.4.4.4\nnameserver 8.8.8.8&quot;</p>
     * @param array $Tags <p>腾讯云标签</p>
     * @param ImageCacheSizeRange $ImageCacheSizeRange <p>镜像缓存盘的动态容量区间</p>
     */
    function __construct()
    {

    }

    /**
     * For internal only. DO NOT USE IT.
     */
    public function deserialize($param)
    {
        if ($param === null) {
            return;
        }
        if (array_key_exists("Images",$param) and $param["Images"] !== null) {
            $this->Images = $param["Images"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("ImageCacheName",$param) and $param["ImageCacheName"] !== null) {
            $this->ImageCacheName = $param["ImageCacheName"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("ImageRegistryCredentials",$param) and $param["ImageRegistryCredentials"] !== null) {
            $this->ImageRegistryCredentials = [];
            foreach ($param["ImageRegistryCredentials"] as $key => $value){
                $obj = new ImageRegistryCredential();
                $obj->deserialize($value);
                array_push($this->ImageRegistryCredentials, $obj);
            }
        }

        if (array_key_exists("ExistedEipId",$param) and $param["ExistedEipId"] !== null) {
            $this->ExistedEipId = $param["ExistedEipId"];
        }

        if (array_key_exists("AutoCreateEip",$param) and $param["AutoCreateEip"] !== null) {
            $this->AutoCreateEip = $param["AutoCreateEip"];
        }

        if (array_key_exists("AutoCreateEipAttribute",$param) and $param["AutoCreateEipAttribute"] !== null) {
            $this->AutoCreateEipAttribute = new EipAttribute();
            $this->AutoCreateEipAttribute->deserialize($param["AutoCreateEipAttribute"]);
        }

        if (array_key_exists("ImageCacheSize",$param) and $param["ImageCacheSize"] !== null) {
            $this->ImageCacheSize = $param["ImageCacheSize"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }

        if (array_key_exists("RegistrySkipVerifyList",$param) and $param["RegistrySkipVerifyList"] !== null) {
            $this->RegistrySkipVerifyList = $param["RegistrySkipVerifyList"];
        }

        if (array_key_exists("RegistryHttpEndPointList",$param) and $param["RegistryHttpEndPointList"] !== null) {
            $this->RegistryHttpEndPointList = $param["RegistryHttpEndPointList"];
        }

        if (array_key_exists("ResolveConfig",$param) and $param["ResolveConfig"] !== null) {
            $this->ResolveConfig = $param["ResolveConfig"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ImageCacheSizeRange",$param) and $param["ImageCacheSizeRange"] !== null) {
            $this->ImageCacheSizeRange = new ImageCacheSizeRange();
            $this->ImageCacheSizeRange->deserialize($param["ImageCacheSizeRange"]);
        }
    }
}
