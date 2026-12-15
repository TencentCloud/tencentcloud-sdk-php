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
namespace TencentCloud\Es\V20180416\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据接入serverless目的端
 *
 * @method string getServerlessId() 获取serverless实例ID
 * @method void setServerlessId(string $ServerlessId) 设置serverless实例ID
 */
class DiSinkServerless extends AbstractModel
{
    /**
     * @var string serverless实例ID
     */
    public $ServerlessId;

    /**
     * @param string $ServerlessId serverless实例ID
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
        if (array_key_exists("ServerlessId",$param) and $param["ServerlessId"] !== null) {
            $this->ServerlessId = $param["ServerlessId"];
        }
    }
}
