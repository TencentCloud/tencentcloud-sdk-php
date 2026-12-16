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
namespace TencentCloud\Workbuddyenterprise\V20260709\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 会话级环境变量集合
 *
 * @method string getMode() 获取append（默认）| override；env 仅同 key 覆盖
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMode(string $Mode) 设置append（默认）| override；env 仅同 key 覆盖
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getItems() 获取环境变量条目列表；缺省=不动，[]=按 mode 执行
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setItems(array $Items) 设置环境变量条目列表；缺省=不动，[]=按 mode 执行
注意：此字段可能返回 null，表示取不到有效值。
 */
class SessionConfigEnvSet extends AbstractModel
{
    /**
     * @var string append（默认）| override；env 仅同 key 覆盖
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Mode;

    /**
     * @var array 环境变量条目列表；缺省=不动，[]=按 mode 执行
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Items;

    /**
     * @param string $Mode append（默认）| override；env 仅同 key 覆盖
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Items 环境变量条目列表；缺省=不动，[]=按 mode 执行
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
        if (array_key_exists("Mode",$param) and $param["Mode"] !== null) {
            $this->Mode = $param["Mode"];
        }

        if (array_key_exists("Items",$param) and $param["Items"] !== null) {
            $this->Items = [];
            foreach ($param["Items"] as $key => $value){
                $obj = new SessionConfigEnv();
                $obj->deserialize($value);
                array_push($this->Items, $obj);
            }
        }
    }
}
