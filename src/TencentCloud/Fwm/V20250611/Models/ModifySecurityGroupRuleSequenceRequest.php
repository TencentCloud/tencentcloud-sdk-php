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
namespace TencentCloud\Fwm\V20250611\Models;
use TencentCloud\Common\AbstractModel;

/**
 * ModifySecurityGroupRuleSequence请求参数结构体
 *
 * @method array getSequences() 获取优先级列表
 * @method void setSequences(array $Sequences) 设置优先级列表
 * @method string getGroupId() 获取规则组Id
 * @method void setGroupId(string $GroupId) 设置规则组Id
 */
class ModifySecurityGroupRuleSequenceRequest extends AbstractModel
{
    /**
     * @var array 优先级列表
     */
    public $Sequences;

    /**
     * @var string 规则组Id
     */
    public $GroupId;

    /**
     * @param array $Sequences 优先级列表
     * @param string $GroupId 规则组Id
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
        if (array_key_exists("Sequences",$param) and $param["Sequences"] !== null) {
            $this->Sequences = [];
            foreach ($param["Sequences"] as $key => $value){
                $obj = new SequenceIndex();
                $obj->deserialize($value);
                array_push($this->Sequences, $obj);
            }
        }

        if (array_key_exists("GroupId",$param) and $param["GroupId"] !== null) {
            $this->GroupId = $param["GroupId"];
        }
    }
}
