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
namespace TencentCloud\Cls\V20201016\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeApiKey返回参数结构体
 *
 * @method string getApiKeyId() 获取<p>API Key ID</p>
 * @method void setApiKeyId(string $ApiKeyId) 设置<p>API Key ID</p>
 * @method string getApplicationId() 获取<p>应用id</p>
 * @method void setApplicationId(string $ApplicationId) 设置<p>应用id</p>
 * @method string getApiKeyName() 获取<p>API Key名称</p>
 * @method void setApiKeyName(string $ApiKeyName) 设置<p>API Key名称</p>
 * @method integer getStatus() 获取<p>状态：1启用，0禁用</p>
 * @method void setStatus(integer $Status) 设置<p>状态：1启用，0禁用</p>
 * @method string getApiKey() 获取<p>API Key值</p>
 * @method void setApiKey(string $ApiKey) 设置<p>API Key值</p>
 * @method integer getSubUin() 获取<p>创建者子账号Uin</p>
 * @method void setSubUin(integer $SubUin) 设置<p>创建者子账号Uin</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method integer getLastUsedTime() 获取<p>最近使用时间（Unix时间戳）</p>
 * @method void setLastUsedTime(integer $LastUsedTime) 设置<p>最近使用时间（Unix时间戳）</p>
 * @method integer getCreateTime() 获取<p>创建时间（Unix时间戳）</p>
 * @method void setCreateTime(integer $CreateTime) 设置<p>创建时间（Unix时间戳）</p>
 * @method integer getUpdateTime() 获取<p>更新时间（Unix时间戳）</p>
 * @method void setUpdateTime(integer $UpdateTime) 设置<p>更新时间（Unix时间戳）</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class DescribeApiKeyResponse extends AbstractModel
{
    /**
     * @var string <p>API Key ID</p>
     */
    public $ApiKeyId;

    /**
     * @var string <p>应用id</p>
     */
    public $ApplicationId;

    /**
     * @var string <p>API Key名称</p>
     */
    public $ApiKeyName;

    /**
     * @var integer <p>状态：1启用，0禁用</p>
     */
    public $Status;

    /**
     * @var string <p>API Key值</p>
     */
    public $ApiKey;

    /**
     * @var integer <p>创建者子账号Uin</p>
     */
    public $SubUin;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var integer <p>最近使用时间（Unix时间戳）</p>
     */
    public $LastUsedTime;

    /**
     * @var integer <p>创建时间（Unix时间戳）</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>更新时间（Unix时间戳）</p>
     */
    public $UpdateTime;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $ApiKeyId <p>API Key ID</p>
     * @param string $ApplicationId <p>应用id</p>
     * @param string $ApiKeyName <p>API Key名称</p>
     * @param integer $Status <p>状态：1启用，0禁用</p>
     * @param string $ApiKey <p>API Key值</p>
     * @param integer $SubUin <p>创建者子账号Uin</p>
     * @param string $Region <p>地域</p>
     * @param integer $LastUsedTime <p>最近使用时间（Unix时间戳）</p>
     * @param integer $CreateTime <p>创建时间（Unix时间戳）</p>
     * @param integer $UpdateTime <p>更新时间（Unix时间戳）</p>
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
        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("ApplicationId",$param) and $param["ApplicationId"] !== null) {
            $this->ApplicationId = $param["ApplicationId"];
        }

        if (array_key_exists("ApiKeyName",$param) and $param["ApiKeyName"] !== null) {
            $this->ApiKeyName = $param["ApiKeyName"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("ApiKey",$param) and $param["ApiKey"] !== null) {
            $this->ApiKey = $param["ApiKey"];
        }

        if (array_key_exists("SubUin",$param) and $param["SubUin"] !== null) {
            $this->SubUin = $param["SubUin"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("LastUsedTime",$param) and $param["LastUsedTime"] !== null) {
            $this->LastUsedTime = $param["LastUsedTime"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
