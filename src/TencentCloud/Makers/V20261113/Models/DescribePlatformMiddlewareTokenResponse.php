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
namespace TencentCloud\Makers\V20261113\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribePlatformMiddlewareToken返回参数结构体
 *
 * @method string getBucket() 获取<p>腾讯云 COS 桶。</p>
 * @method void setBucket(string $Bucket) 设置<p>腾讯云 COS 桶。</p>
 * @method string getRegion() 获取<p>腾讯云 COS 地域。</p>
 * @method void setRegion(string $Region) 设置<p>腾讯云 COS 地域。</p>
 * @method string getSourceKey() 获取<p>实际上传路径，调用ModifyPlatformMiddleware时传入。</p>
 * @method void setSourceKey(string $SourceKey) 设置<p>实际上传路径，调用ModifyPlatformMiddleware时传入。</p>
 * @method string getTmpSecretId() 获取<p>腾讯云 COS 桶临时密钥ID。</p>
 * @method void setTmpSecretId(string $TmpSecretId) 设置<p>腾讯云 COS 桶临时密钥ID。</p>
 * @method string getTmpSecretKey() 获取<p>腾讯云 COS 桶临时密钥Key。</p>
 * @method void setTmpSecretKey(string $TmpSecretKey) 设置<p>腾讯云 COS 桶临时密钥Key。</p>
 * @method string getSessionToken() 获取<p>腾讯云 COS Token。</p>
 * @method void setSessionToken(string $SessionToken) 设置<p>腾讯云 COS Token。</p>
 * @method integer getExpiredTime() 获取<p>临时秘钥过期时间戳。</p><p>单位：秒</p>
 * @method void setExpiredTime(integer $ExpiredTime) 设置<p>临时秘钥过期时间戳。</p><p>单位：秒</p>
 * @method integer getMaxFileSizeBytes() 获取<p>可上传最大文件大小。</p><p>单位：字节</p>
 * @method void setMaxFileSizeBytes(integer $MaxFileSizeBytes) 设置<p>可上传最大文件大小。</p><p>单位：字节</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribePlatformMiddlewareTokenResponse extends AbstractModel
{
    /**
     * @var string <p>腾讯云 COS 桶。</p>
     */
    public $Bucket;

    /**
     * @var string <p>腾讯云 COS 地域。</p>
     */
    public $Region;

    /**
     * @var string <p>实际上传路径，调用ModifyPlatformMiddleware时传入。</p>
     */
    public $SourceKey;

    /**
     * @var string <p>腾讯云 COS 桶临时密钥ID。</p>
     */
    public $TmpSecretId;

    /**
     * @var string <p>腾讯云 COS 桶临时密钥Key。</p>
     */
    public $TmpSecretKey;

    /**
     * @var string <p>腾讯云 COS Token。</p>
     */
    public $SessionToken;

    /**
     * @var integer <p>临时秘钥过期时间戳。</p><p>单位：秒</p>
     */
    public $ExpiredTime;

    /**
     * @var integer <p>可上传最大文件大小。</p><p>单位：字节</p>
     */
    public $MaxFileSizeBytes;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Bucket <p>腾讯云 COS 桶。</p>
     * @param string $Region <p>腾讯云 COS 地域。</p>
     * @param string $SourceKey <p>实际上传路径，调用ModifyPlatformMiddleware时传入。</p>
     * @param string $TmpSecretId <p>腾讯云 COS 桶临时密钥ID。</p>
     * @param string $TmpSecretKey <p>腾讯云 COS 桶临时密钥Key。</p>
     * @param string $SessionToken <p>腾讯云 COS Token。</p>
     * @param integer $ExpiredTime <p>临时秘钥过期时间戳。</p><p>单位：秒</p>
     * @param integer $MaxFileSizeBytes <p>可上传最大文件大小。</p><p>单位：字节</p>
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
        if (array_key_exists("Bucket",$param) and $param["Bucket"] !== null) {
            $this->Bucket = $param["Bucket"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("SourceKey",$param) and $param["SourceKey"] !== null) {
            $this->SourceKey = $param["SourceKey"];
        }

        if (array_key_exists("TmpSecretId",$param) and $param["TmpSecretId"] !== null) {
            $this->TmpSecretId = $param["TmpSecretId"];
        }

        if (array_key_exists("TmpSecretKey",$param) and $param["TmpSecretKey"] !== null) {
            $this->TmpSecretKey = $param["TmpSecretKey"];
        }

        if (array_key_exists("SessionToken",$param) and $param["SessionToken"] !== null) {
            $this->SessionToken = $param["SessionToken"];
        }

        if (array_key_exists("ExpiredTime",$param) and $param["ExpiredTime"] !== null) {
            $this->ExpiredTime = $param["ExpiredTime"];
        }

        if (array_key_exists("MaxFileSizeBytes",$param) and $param["MaxFileSizeBytes"] !== null) {
            $this->MaxFileSizeBytes = $param["MaxFileSizeBytes"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
