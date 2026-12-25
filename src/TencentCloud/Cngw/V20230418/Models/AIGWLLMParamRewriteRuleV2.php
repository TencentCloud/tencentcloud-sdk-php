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
 * 有序参数改写规则
 *
 * @method string getId() 获取规则 ID。
 * @method void setId(string $Id) 设置规则 ID。
 * @method string getLocation() 获取位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
 * @method void setLocation(string $Location) 设置位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
 * @method array getConditions() 获取匹配条件列表。最多 5 条，全部满足才执行。条件按改写前的原始内容判断。
 * @method void setConditions(array $Conditions) 设置匹配条件列表。最多 5 条，全部满足才执行。条件按改写前的原始内容判断。
 * @method array getActions() 获取动作列表。按数组顺序执行，后一条可以看到前一条的写入结果。
 * @method void setActions(array $Actions) 设置动作列表。按数组顺序执行，后一条可以看到前一条的写入结果。
 */
class AIGWLLMParamRewriteRuleV2 extends AbstractModel
{
    /**
     * @var string 规则 ID。
     */
    public $Id;

    /**
     * @var string 位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
     */
    public $Location;

    /**
     * @var array 匹配条件列表。最多 5 条，全部满足才执行。条件按改写前的原始内容判断。
     */
    public $Conditions;

    /**
     * @var array 动作列表。按数组顺序执行，后一条可以看到前一条的写入结果。
     */
    public $Actions;

    /**
     * @param string $Id 规则 ID。
     * @param string $Location 位置。规则取值：
- req-body：请求 Body
- req-query：请求 Query
- resp-body：响应 Body
条件还可以取 req-header、resp-header。请求阶段只能使用请求侧位置，响应阶段只能使用响应侧位置。Header 键名不区分大小写。
     * @param array $Conditions 匹配条件列表。最多 5 条，全部满足才执行。条件按改写前的原始内容判断。
     * @param array $Actions 动作列表。按数组顺序执行，后一条可以看到前一条的写入结果。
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("Conditions",$param) and $param["Conditions"] !== null) {
            $this->Conditions = [];
            foreach ($param["Conditions"] as $key => $value){
                $obj = new AIGWLLMParamRewriteCondition();
                $obj->deserialize($value);
                array_push($this->Conditions, $obj);
            }
        }

        if (array_key_exists("Actions",$param) and $param["Actions"] !== null) {
            $this->Actions = [];
            foreach ($param["Actions"] as $key => $value){
                $obj = new AIGWLLMParamRewriteAction();
                $obj->deserialize($value);
                array_push($this->Actions, $obj);
            }
        }
    }
}
