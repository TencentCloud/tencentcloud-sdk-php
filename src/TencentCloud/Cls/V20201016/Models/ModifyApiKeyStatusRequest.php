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
 * ModifyApiKeyStatus请求参数结构体
 *
 * @method string getApplicationId() 获取<p>应用ID</p>
 * @method void setApplicationId(string $ApplicationId) 设置<p>应用ID</p>
 * @method string getApiKeyId() 获取<p>API Key ID</p>
 * @method void setApiKeyId(string $ApiKeyId) 设置<p>API Key ID</p>
 * @method integer getStatus() 获取<p>目标状态：1启用，0禁用</p>
 * @method void setStatus(integer $Status) 设置<p>目标状态：1启用，0禁用</p>
 */
class ModifyApiKeyStatusRequest extends AbstractModel
{
    /**
     * @var string <p>应用ID</p>
     */
    public $ApplicationId;

    /**
     * @var string <p>API Key ID</p>
     */
    public $ApiKeyId;

    /**
     * @var integer <p>目标状态：1启用，0禁用</p>
     */
    public $Status;

    /**
     * @param string $ApplicationId <p>应用ID</p>
     * @param string $ApiKeyId <p>API Key ID</p>
     * @param integer $Status <p>目标状态：1启用，0禁用</p>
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
        if (array_key_exists("ApplicationId",$param) and $param["ApplicationId"] !== null) {
            $this->ApplicationId = $param["ApplicationId"];
        }

        if (array_key_exists("ApiKeyId",$param) and $param["ApiKeyId"] !== null) {
            $this->ApiKeyId = $param["ApiKeyId"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }
    }
}
