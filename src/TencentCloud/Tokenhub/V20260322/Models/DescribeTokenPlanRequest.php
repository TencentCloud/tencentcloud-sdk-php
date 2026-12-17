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
namespace TencentCloud\Tokenhub\V20260322\Models;
use TencentCloud\Common\AbstractModel;

/**
 * DescribeTokenPlan请求参数结构体
 *
 * @method string getTeamId() 获取<p>套餐 ID。可通过 DescribeTokenPlanList 接口获取。</p>
 * @method void setTeamId(string $TeamId) 设置<p>套餐 ID。可通过 DescribeTokenPlanList 接口获取。</p>
 */
class DescribeTokenPlanRequest extends AbstractModel
{
    /**
     * @var string <p>套餐 ID。可通过 DescribeTokenPlanList 接口获取。</p>
     */
    public $TeamId;

    /**
     * @param string $TeamId <p>套餐 ID。可通过 DescribeTokenPlanList 接口获取。</p>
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
        if (array_key_exists("TeamId",$param) and $param["TeamId"] !== null) {
            $this->TeamId = $param["TeamId"];
        }
    }
}
