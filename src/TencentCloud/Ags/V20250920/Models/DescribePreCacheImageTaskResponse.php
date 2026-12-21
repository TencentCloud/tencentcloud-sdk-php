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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribePreCacheImageTask返回参数结构体
 *
 * @method string getImage() 获取<p>镜像地址</p>
 * @method void setImage(string $Image) 设置<p>镜像地址</p>
 * @method string getImageDigest() 获取<p>镜像 Digest</p>
 * @method void setImageDigest(string $ImageDigest) 设置<p>镜像 Digest</p>
 * @method string getImageRegistryType() 获取<p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
 * @method void setImageRegistryType(string $ImageRegistryType) 设置<p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
 * @method string getStatus() 获取<p>普通镜像或镜像卷的预热状态。</p><p>枚举值：</p><ul><li>Pending： 等待预热</li><li>Processing： 预热中</li><li>Success： 预热成功</li><li>Failed： 预热失败</li><li>Cancelled： 已取消</li><li>Deleted： 已删除或已卸载</li><li>Isolated： 已隔离，仅适用于普通镜像</li></ul>
 * @method void setStatus(string $Status) 设置<p>普通镜像或镜像卷的预热状态。</p><p>枚举值：</p><ul><li>Pending： 等待预热</li><li>Processing： 预热中</li><li>Success： 预热成功</li><li>Failed： 预热失败</li><li>Cancelled： 已取消</li><li>Deleted： 已删除或已卸载</li><li>Isolated： 已隔离，仅适用于普通镜像</li></ul>
 * @method string getMessage() 获取<p>镜像预热状态描述</p>
 * @method void setMessage(string $Message) 设置<p>镜像预热状态描述</p>
 * @method string getCreateTime() 获取<p>镜像预热创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>镜像预热创建时间</p>
 * @method string getPreCacheImageId() 获取<p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>命中已登记的预热资源时返回。仅按镜像参数查到尚未登记的结果时，不返回此字段。</p>
 * @method void setPreCacheImageId(string $PreCacheImageId) 设置<p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>命中已登记的预热资源时返回。仅按镜像参数查到尚未登记的结果时，不返回此字段。</p>
 * @method string getSourceType() 获取<p>镜像预热资源的来源类型，取值为 EXPLICIT、AUTO</p><p>枚举值：</p><ul><li>EXPLICIT： 手动创建</li><li>AUTO： 自动创建</li><li>TCR_AUTO： TCR自动预热</li></ul>
 * @method void setSourceType(string $SourceType) 设置<p>镜像预热资源的来源类型，取值为 EXPLICIT、AUTO</p><p>枚举值：</p><ul><li>EXPLICIT： 手动创建</li><li>AUTO： 自动创建</li><li>TCR_AUTO： TCR自动预热</li></ul>
 * @method integer getCachedImageSizeBytes() 获取<p>镜像预热存储大小</p><p>单位：Byte</p>
 * @method void setCachedImageSizeBytes(integer $CachedImageSizeBytes) 设置<p>镜像预热存储大小</p><p>单位：Byte</p>
 * @method string getReadyTime() 获取<p>镜像预热完成时间</p>
 * @method void setReadyTime(string $ReadyTime) 设置<p>镜像预热完成时间</p>
 * @method string getLastUsedTime() 获取<p>该预热镜像最近一次被沙箱实例使用时间</p>
 * @method void setLastUsedTime(string $LastUsedTime) 设置<p>该预热镜像最近一次被沙箱实例使用时间</p>
 * @method string getIdleTTL() 获取<p>镜像预热闲置清理时间</p><p>枚举值：</p><ul><li>inherit： 继承账号配置的自动清理策略</li><li>0： 永不自动清理</li><li>正整数加 m/h/d： 空闲相应时间后自动清理</li></ul>
 * @method void setIdleTTL(string $IdleTTL) 设置<p>镜像预热闲置清理时间</p><p>枚举值：</p><ul><li>inherit： 继承账号配置的自动清理策略</li><li>0： 永不自动清理</li><li>正整数加 m/h/d： 空闲相应时间后自动清理</li></ul>
 * @method string getExpireTime() 获取<p>预计过期清理时间</p>
 * @method void setExpireTime(string $ExpireTime) 设置<p>预计过期清理时间</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribePreCacheImageTaskResponse extends AbstractModel
{
    /**
     * @var string <p>镜像地址</p>
     */
    public $Image;

    /**
     * @var string <p>镜像 Digest</p>
     */
    public $ImageDigest;

    /**
     * @var string <p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
     */
    public $ImageRegistryType;

    /**
     * @var string <p>普通镜像或镜像卷的预热状态。</p><p>枚举值：</p><ul><li>Pending： 等待预热</li><li>Processing： 预热中</li><li>Success： 预热成功</li><li>Failed： 预热失败</li><li>Cancelled： 已取消</li><li>Deleted： 已删除或已卸载</li><li>Isolated： 已隔离，仅适用于普通镜像</li></ul>
     */
    public $Status;

    /**
     * @var string <p>镜像预热状态描述</p>
     */
    public $Message;

    /**
     * @var string <p>镜像预热创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>命中已登记的预热资源时返回。仅按镜像参数查到尚未登记的结果时，不返回此字段。</p>
     */
    public $PreCacheImageId;

    /**
     * @var string <p>镜像预热资源的来源类型，取值为 EXPLICIT、AUTO</p><p>枚举值：</p><ul><li>EXPLICIT： 手动创建</li><li>AUTO： 自动创建</li><li>TCR_AUTO： TCR自动预热</li></ul>
     */
    public $SourceType;

    /**
     * @var integer <p>镜像预热存储大小</p><p>单位：Byte</p>
     */
    public $CachedImageSizeBytes;

    /**
     * @var string <p>镜像预热完成时间</p>
     */
    public $ReadyTime;

    /**
     * @var string <p>该预热镜像最近一次被沙箱实例使用时间</p>
     */
    public $LastUsedTime;

    /**
     * @var string <p>镜像预热闲置清理时间</p><p>枚举值：</p><ul><li>inherit： 继承账号配置的自动清理策略</li><li>0： 永不自动清理</li><li>正整数加 m/h/d： 空闲相应时间后自动清理</li></ul>
     */
    public $IdleTTL;

    /**
     * @var string <p>预计过期清理时间</p>
     */
    public $ExpireTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Image <p>镜像地址</p>
     * @param string $ImageDigest <p>镜像 Digest</p>
     * @param string $ImageRegistryType <p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
     * @param string $Status <p>普通镜像或镜像卷的预热状态。</p><p>枚举值：</p><ul><li>Pending： 等待预热</li><li>Processing： 预热中</li><li>Success： 预热成功</li><li>Failed： 预热失败</li><li>Cancelled： 已取消</li><li>Deleted： 已删除或已卸载</li><li>Isolated： 已隔离，仅适用于普通镜像</li></ul>
     * @param string $Message <p>镜像预热状态描述</p>
     * @param string $CreateTime <p>镜像预热创建时间</p>
     * @param string $PreCacheImageId <p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>命中已登记的预热资源时返回。仅按镜像参数查到尚未登记的结果时，不返回此字段。</p>
     * @param string $SourceType <p>镜像预热资源的来源类型，取值为 EXPLICIT、AUTO</p><p>枚举值：</p><ul><li>EXPLICIT： 手动创建</li><li>AUTO： 自动创建</li><li>TCR_AUTO： TCR自动预热</li></ul>
     * @param integer $CachedImageSizeBytes <p>镜像预热存储大小</p><p>单位：Byte</p>
     * @param string $ReadyTime <p>镜像预热完成时间</p>
     * @param string $LastUsedTime <p>该预热镜像最近一次被沙箱实例使用时间</p>
     * @param string $IdleTTL <p>镜像预热闲置清理时间</p><p>枚举值：</p><ul><li>inherit： 继承账号配置的自动清理策略</li><li>0： 永不自动清理</li><li>正整数加 m/h/d： 空闲相应时间后自动清理</li></ul>
     * @param string $ExpireTime <p>预计过期清理时间</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("Image",$param) and $param["Image"] !== null) {
            $this->Image = $param["Image"];
        }

        if (array_key_exists("ImageDigest",$param) and $param["ImageDigest"] !== null) {
            $this->ImageDigest = $param["ImageDigest"];
        }

        if (array_key_exists("ImageRegistryType",$param) and $param["ImageRegistryType"] !== null) {
            $this->ImageRegistryType = $param["ImageRegistryType"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("PreCacheImageId",$param) and $param["PreCacheImageId"] !== null) {
            $this->PreCacheImageId = $param["PreCacheImageId"];
        }

        if (array_key_exists("SourceType",$param) and $param["SourceType"] !== null) {
            $this->SourceType = $param["SourceType"];
        }

        if (array_key_exists("CachedImageSizeBytes",$param) and $param["CachedImageSizeBytes"] !== null) {
            $this->CachedImageSizeBytes = $param["CachedImageSizeBytes"];
        }

        if (array_key_exists("ReadyTime",$param) and $param["ReadyTime"] !== null) {
            $this->ReadyTime = $param["ReadyTime"];
        }

        if (array_key_exists("LastUsedTime",$param) and $param["LastUsedTime"] !== null) {
            $this->LastUsedTime = $param["LastUsedTime"];
        }

        if (array_key_exists("IdleTTL",$param) and $param["IdleTTL"] !== null) {
            $this->IdleTTL = $param["IdleTTL"];
        }

        if (array_key_exists("ExpireTime",$param) and $param["ExpireTime"] !== null) {
            $this->ExpireTime = $param["ExpireTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
