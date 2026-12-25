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
 * 同[CfsConfig](https://document.capi.woa.com/document/product/583/17244#CfsConfig)
 *
 * @method array getCfsInsList() 获取<p>文件系统配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCfsInsList(array $CfsInsList) 设置<p>文件系统配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class CfsConfig extends AbstractModel
{
    /**
     * @var array <p>文件系统配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CfsInsList;

    /**
     * @param array $CfsInsList <p>文件系统配置列表</p>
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
        if (array_key_exists("CfsInsList",$param) and $param["CfsInsList"] !== null) {
            $this->CfsInsList = [];
            foreach ($param["CfsInsList"] as $key => $value){
                $obj = new CfsIns();
                $obj->deserialize($value);
                array_push($this->CfsInsList, $obj);
            }
        }
    }
}
