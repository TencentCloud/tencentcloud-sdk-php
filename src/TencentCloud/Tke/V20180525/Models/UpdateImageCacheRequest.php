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
 * UpdateImageCache请求参数结构体
 *
 * @method string getImageCacheId() 获取<p>镜像缓存ID</p>
 * @method void setImageCacheId(string $ImageCacheId) 设置<p>镜像缓存ID</p>
 * @method string getImageCacheName() 获取<p>镜像缓存名称</p>
 * @method void setImageCacheName(string $ImageCacheName) 设置<p>镜像缓存名称</p>
 * @method array getImageRegistryCredentials() 获取<p>镜像仓库凭证数组</p>
 * @method void setImageRegistryCredentials(array $ImageRegistryCredentials) 设置<p>镜像仓库凭证数组</p>
 * @method array getImages() 获取<p>用于制作镜像缓存的容器镜像列表</p>
 * @method void setImages(array $Images) 设置<p>用于制作镜像缓存的容器镜像列表</p>
 * @method integer getImageCacheSize() 获取<p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
 * @method void setImageCacheSize(integer $ImageCacheSize) 设置<p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
 * @method integer getRetentionDays() 获取<p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
 * @method void setRetentionDays(integer $RetentionDays) 设置<p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
 * @method array getSecurityGroupIds() 获取<p>安全组Id</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>安全组Id</p>
 * @method array getTags() 获取<p>腾讯云标签</p>
 * @method void setTags(array $Tags) 设置<p>腾讯云标签</p>
 * @method ImageCacheSizeRange getImageCacheSizeRange() 获取<p>镜像缓存盘的动态容量区间</p>
 * @method void setImageCacheSizeRange(ImageCacheSizeRange $ImageCacheSizeRange) 设置<p>镜像缓存盘的动态容量区间</p>
 */
class UpdateImageCacheRequest extends AbstractModel
{
    /**
     * @var string <p>镜像缓存ID</p>
     */
    public $ImageCacheId;

    /**
     * @var string <p>镜像缓存名称</p>
     */
    public $ImageCacheName;

    /**
     * @var array <p>镜像仓库凭证数组</p>
     */
    public $ImageRegistryCredentials;

    /**
     * @var array <p>用于制作镜像缓存的容器镜像列表</p>
     */
    public $Images;

    /**
     * @var integer <p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
     */
    public $ImageCacheSize;

    /**
     * @var integer <p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
     */
    public $RetentionDays;

    /**
     * @var array <p>安全组Id</p>
     */
    public $SecurityGroupIds;

    /**
     * @var array <p>腾讯云标签</p>
     */
    public $Tags;

    /**
     * @var ImageCacheSizeRange <p>镜像缓存盘的动态容量区间</p>
     */
    public $ImageCacheSizeRange;

    /**
     * @param string $ImageCacheId <p>镜像缓存ID</p>
     * @param string $ImageCacheName <p>镜像缓存名称</p>
     * @param array $ImageRegistryCredentials <p>镜像仓库凭证数组</p>
     * @param array $Images <p>用于制作镜像缓存的容器镜像列表</p>
     * @param integer $ImageCacheSize <p>镜像缓存的大小。默认为20 GiB。取值范围参考<a href="https://cloud.tencent.com/document/product/362/2353">云硬盘类型</a>中的高性能云盘类型的大小限制。</p>
     * @param integer $RetentionDays <p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
     * @param array $SecurityGroupIds <p>安全组Id</p>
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
        if (array_key_exists("ImageCacheId",$param) and $param["ImageCacheId"] !== null) {
            $this->ImageCacheId = $param["ImageCacheId"];
        }

        if (array_key_exists("ImageCacheName",$param) and $param["ImageCacheName"] !== null) {
            $this->ImageCacheName = $param["ImageCacheName"];
        }

        if (array_key_exists("ImageRegistryCredentials",$param) and $param["ImageRegistryCredentials"] !== null) {
            $this->ImageRegistryCredentials = [];
            foreach ($param["ImageRegistryCredentials"] as $key => $value){
                $obj = new ImageRegistryCredential();
                $obj->deserialize($value);
                array_push($this->ImageRegistryCredentials, $obj);
            }
        }

        if (array_key_exists("Images",$param) and $param["Images"] !== null) {
            $this->Images = $param["Images"];
        }

        if (array_key_exists("ImageCacheSize",$param) and $param["ImageCacheSize"] !== null) {
            $this->ImageCacheSize = $param["ImageCacheSize"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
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
