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
namespace TencentCloud\Cngw\V20230418\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DeleteAIGWLLMCustomModel请求参数结构体
 *
 * @method string getGatewayId() 获取<p>网关实例 ID</p>
 * @method void setGatewayId(string $GatewayId) 设置<p>网关实例 ID</p>
 * @method string getCustomModelId() 获取<p>自定义模型 ID。以 cm- 开头，其余仅允许字母、数字、-、_、.，且属于本实例。创建接口返回的 ID 为 cm- 加 8 位十六进制。</p>
 * @method void setCustomModelId(string $CustomModelId) 设置<p>自定义模型 ID。以 cm- 开头，其余仅允许字母、数字、-、_、.，且属于本实例。创建接口返回的 ID 为 cm- 加 8 位十六进制。</p>
 */
class DeleteAIGWLLMCustomModelRequest extends AbstractModel
{
    /**
     * @var string <p>网关实例 ID</p>
     */
    public $GatewayId;

    /**
     * @var string <p>自定义模型 ID。以 cm- 开头，其余仅允许字母、数字、-、_、.，且属于本实例。创建接口返回的 ID 为 cm- 加 8 位十六进制。</p>
     */
    public $CustomModelId;

    /**
     * @param string $GatewayId <p>网关实例 ID</p>
     * @param string $CustomModelId <p>自定义模型 ID。以 cm- 开头，其余仅允许字母、数字、-、_、.，且属于本实例。创建接口返回的 ID 为 cm- 加 8 位十六进制。</p>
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
        if (array_key_exists("GatewayId",$param) and $param["GatewayId"] !== null) {
            $this->GatewayId = $param["GatewayId"];
        }

        if (array_key_exists("CustomModelId",$param) and $param["CustomModelId"] !== null) {
            $this->CustomModelId = $param["CustomModelId"];
        }
    }
}
