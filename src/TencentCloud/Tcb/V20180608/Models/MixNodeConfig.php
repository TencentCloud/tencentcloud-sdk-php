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
namespace TencentCloud\Tcb\V20180608\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 动态并发配置

同[MixNodeConfig](https://document.capi.woa.com/document/product/583/17244#MixNodeConfig)
 *
 * @method string getNodeSpec() 获取<p>GPU机型名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeSpec(string $NodeSpec) 设置<p>GPU机型名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getNum() 获取<p>并发个数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNum(integer $Num) 设置<p>并发个数</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MixNodeConfig extends AbstractModel
{
    /**
     * @var string <p>GPU机型名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeSpec;

    /**
     * @var integer <p>并发个数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Num;

    /**
     * @param string $NodeSpec <p>GPU机型名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Num <p>并发个数</p>
注意：此字段可能返回 null，表示取不到有效值。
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
        if (array_key_exists("NodeSpec",$param) and $param["NodeSpec"] !== null) {
            $this->NodeSpec = $param["NodeSpec"];
        }

        if (array_key_exists("Num",$param) and $param["Num"] !== null) {
            $this->Num = $param["Num"];
        }
    }
}
