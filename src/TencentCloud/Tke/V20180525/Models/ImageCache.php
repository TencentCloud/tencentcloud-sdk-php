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
 * 镜像缓存的信息
 *
 * @method string getImageCacheId() 获取<p>镜像缓存Id</p>
 * @method void setImageCacheId(string $ImageCacheId) 设置<p>镜像缓存Id</p>
 * @method string getImageCacheName() 获取<p>镜像缓存名称</p>
 * @method void setImageCacheName(string $ImageCacheName) 设置<p>镜像缓存名称</p>
 * @method integer getImageCacheSize() 获取<p>镜像缓存大小。单位：GiB</p>
 * @method void setImageCacheSize(integer $ImageCacheSize) 设置<p>镜像缓存大小。单位：GiB</p>
 * @method array getImages() 获取<p>镜像缓存包含的镜像列表</p>
 * @method void setImages(array $Images) 设置<p>镜像缓存包含的镜像列表</p>
 * @method string getCreationTime() 获取<p>创建时间</p>
 * @method void setCreationTime(string $CreationTime) 设置<p>创建时间</p>
 * @method string getExpireDateTime() 获取<p>到期时间</p>
 * @method void setExpireDateTime(string $ExpireDateTime) 设置<p>到期时间</p>
 * @method array getEvents() 获取<p>镜像缓存事件信息</p>
 * @method void setEvents(array $Events) 设置<p>镜像缓存事件信息</p>
 * @method string getLastMatchedTime() 获取<p>最新一次匹配到镜像缓存的时间</p>
 * @method void setLastMatchedTime(string $LastMatchedTime) 设置<p>最新一次匹配到镜像缓存的时间</p>
 * @method string getSnapshotId() 获取<p>镜像缓存对应的快照Id</p>
 * @method void setSnapshotId(string $SnapshotId) 设置<p>镜像缓存对应的快照Id</p>
 * @method string getStatus() 获取<p>镜像缓存状态，可能取值：<br>Pending：创建中<br>Ready：创建完成<br>Failed：创建失败<br>Updating：更新中<br>UpdateFailed：更新失败<br>只有状态为Ready时，才能正常使用镜像缓存</p>
 * @method void setStatus(string $Status) 设置<p>镜像缓存状态，可能取值：<br>Pending：创建中<br>Ready：创建完成<br>Failed：创建失败<br>Updating：更新中<br>UpdateFailed：更新失败<br>只有状态为Ready时，才能正常使用镜像缓存</p>
 * @method integer getRetentionDays() 获取<p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
 * @method void setRetentionDays(integer $RetentionDays) 设置<p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
 * @method array getImageRegistryCredentials() 获取<p>镜像拉取凭证</p>
 * @method void setImageRegistryCredentials(array $ImageRegistryCredentials) 设置<p>镜像拉取凭证</p>
 * @method array getTags() 获取<p>腾讯云标签</p>
 * @method void setTags(array $Tags) 设置<p>腾讯云标签</p>
 * @method string getImageCacheType() 获取<p>镜像缓存类型</p>
 * @method void setImageCacheType(string $ImageCacheType) 设置<p>镜像缓存类型</p>
 * @method string getSnapshotter() 获取<p>镜像缓存所属snapshotter类型</p>
 * @method void setSnapshotter(string $Snapshotter) 设置<p>镜像缓存所属snapshotter类型</p>
 * @method ImageCacheSizeRange getImageCacheSizeRange() 获取<p>镜像缓存盘的动态容量区间</p>
 * @method void setImageCacheSizeRange(ImageCacheSizeRange $ImageCacheSizeRange) 设置<p>镜像缓存盘的动态容量区间</p>
 * @method integer getSnapshotDiskSize() 获取<p>SnapshotId 对应的源盘容量</p><p>单位：GiB</p>
 * @method void setSnapshotDiskSize(integer $SnapshotDiskSize) 设置<p>SnapshotId 对应的源盘容量</p><p>单位：GiB</p>
 * @method integer getSnapshotUsedSizeMiB() 获取<p>SnapshotId 对应的快照实际占用量</p><p>单位：MiB</p>
 * @method void setSnapshotUsedSizeMiB(integer $SnapshotUsedSizeMiB) 设置<p>SnapshotId 对应的快照实际占用量</p><p>单位：MiB</p>
 */
class ImageCache extends AbstractModel
{
    /**
     * @var string <p>镜像缓存Id</p>
     */
    public $ImageCacheId;

    /**
     * @var string <p>镜像缓存名称</p>
     */
    public $ImageCacheName;

    /**
     * @var integer <p>镜像缓存大小。单位：GiB</p>
     */
    public $ImageCacheSize;

    /**
     * @var array <p>镜像缓存包含的镜像列表</p>
     */
    public $Images;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreationTime;

    /**
     * @var string <p>到期时间</p>
     */
    public $ExpireDateTime;

    /**
     * @var array <p>镜像缓存事件信息</p>
     */
    public $Events;

    /**
     * @var string <p>最新一次匹配到镜像缓存的时间</p>
     */
    public $LastMatchedTime;

    /**
     * @var string <p>镜像缓存对应的快照Id</p>
     */
    public $SnapshotId;

    /**
     * @var string <p>镜像缓存状态，可能取值：<br>Pending：创建中<br>Ready：创建完成<br>Failed：创建失败<br>Updating：更新中<br>UpdateFailed：更新失败<br>只有状态为Ready时，才能正常使用镜像缓存</p>
     */
    public $Status;

    /**
     * @var integer <p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
     */
    public $RetentionDays;

    /**
     * @var array <p>镜像拉取凭证</p>
     */
    public $ImageRegistryCredentials;

    /**
     * @var array <p>腾讯云标签</p>
     */
    public $Tags;

    /**
     * @var string <p>镜像缓存类型</p>
     */
    public $ImageCacheType;

    /**
     * @var string <p>镜像缓存所属snapshotter类型</p>
     */
    public $Snapshotter;

    /**
     * @var ImageCacheSizeRange <p>镜像缓存盘的动态容量区间</p>
     */
    public $ImageCacheSizeRange;

    /**
     * @var integer <p>SnapshotId 对应的源盘容量</p><p>单位：GiB</p>
     */
    public $SnapshotDiskSize;

    /**
     * @var integer <p>SnapshotId 对应的快照实际占用量</p><p>单位：MiB</p>
     */
    public $SnapshotUsedSizeMiB;

    /**
     * @param string $ImageCacheId <p>镜像缓存Id</p>
     * @param string $ImageCacheName <p>镜像缓存名称</p>
     * @param integer $ImageCacheSize <p>镜像缓存大小。单位：GiB</p>
     * @param array $Images <p>镜像缓存包含的镜像列表</p>
     * @param string $CreationTime <p>创建时间</p>
     * @param string $ExpireDateTime <p>到期时间</p>
     * @param array $Events <p>镜像缓存事件信息</p>
     * @param string $LastMatchedTime <p>最新一次匹配到镜像缓存的时间</p>
     * @param string $SnapshotId <p>镜像缓存对应的快照Id</p>
     * @param string $Status <p>镜像缓存状态，可能取值：<br>Pending：创建中<br>Ready：创建完成<br>Failed：创建失败<br>Updating：更新中<br>UpdateFailed：更新失败<br>只有状态为Ready时，才能正常使用镜像缓存</p>
     * @param integer $RetentionDays <p>镜像缓存保留时间天数，过期将会自动清理，默认为0，永不过期。</p>
     * @param array $ImageRegistryCredentials <p>镜像拉取凭证</p>
     * @param array $Tags <p>腾讯云标签</p>
     * @param string $ImageCacheType <p>镜像缓存类型</p>
     * @param string $Snapshotter <p>镜像缓存所属snapshotter类型</p>
     * @param ImageCacheSizeRange $ImageCacheSizeRange <p>镜像缓存盘的动态容量区间</p>
     * @param integer $SnapshotDiskSize <p>SnapshotId 对应的源盘容量</p><p>单位：GiB</p>
     * @param integer $SnapshotUsedSizeMiB <p>SnapshotId 对应的快照实际占用量</p><p>单位：MiB</p>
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

        if (array_key_exists("ImageCacheSize",$param) and $param["ImageCacheSize"] !== null) {
            $this->ImageCacheSize = $param["ImageCacheSize"];
        }

        if (array_key_exists("Images",$param) and $param["Images"] !== null) {
            $this->Images = $param["Images"];
        }

        if (array_key_exists("CreationTime",$param) and $param["CreationTime"] !== null) {
            $this->CreationTime = $param["CreationTime"];
        }

        if (array_key_exists("ExpireDateTime",$param) and $param["ExpireDateTime"] !== null) {
            $this->ExpireDateTime = $param["ExpireDateTime"];
        }

        if (array_key_exists("Events",$param) and $param["Events"] !== null) {
            $this->Events = [];
            foreach ($param["Events"] as $key => $value){
                $obj = new ImageCacheEvent();
                $obj->deserialize($value);
                array_push($this->Events, $obj);
            }
        }

        if (array_key_exists("LastMatchedTime",$param) and $param["LastMatchedTime"] !== null) {
            $this->LastMatchedTime = $param["LastMatchedTime"];
        }

        if (array_key_exists("SnapshotId",$param) and $param["SnapshotId"] !== null) {
            $this->SnapshotId = $param["SnapshotId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("RetentionDays",$param) and $param["RetentionDays"] !== null) {
            $this->RetentionDays = $param["RetentionDays"];
        }

        if (array_key_exists("ImageRegistryCredentials",$param) and $param["ImageRegistryCredentials"] !== null) {
            $this->ImageRegistryCredentials = [];
            foreach ($param["ImageRegistryCredentials"] as $key => $value){
                $obj = new ImageRegistryCredential();
                $obj->deserialize($value);
                array_push($this->ImageRegistryCredentials, $obj);
            }
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new Tag();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("ImageCacheType",$param) and $param["ImageCacheType"] !== null) {
            $this->ImageCacheType = $param["ImageCacheType"];
        }

        if (array_key_exists("Snapshotter",$param) and $param["Snapshotter"] !== null) {
            $this->Snapshotter = $param["Snapshotter"];
        }

        if (array_key_exists("ImageCacheSizeRange",$param) and $param["ImageCacheSizeRange"] !== null) {
            $this->ImageCacheSizeRange = new ImageCacheSizeRange();
            $this->ImageCacheSizeRange->deserialize($param["ImageCacheSizeRange"]);
        }

        if (array_key_exists("SnapshotDiskSize",$param) and $param["SnapshotDiskSize"] !== null) {
            $this->SnapshotDiskSize = $param["SnapshotDiskSize"];
        }

        if (array_key_exists("SnapshotUsedSizeMiB",$param) and $param["SnapshotUsedSizeMiB"] !== null) {
            $this->SnapshotUsedSizeMiB = $param["SnapshotUsedSizeMiB"];
        }
    }
}
