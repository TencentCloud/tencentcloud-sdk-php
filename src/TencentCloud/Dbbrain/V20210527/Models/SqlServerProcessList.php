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
namespace TencentCloud\Dbbrain\V20210527\Models;
use TencentCloud\Common\AbstractModel;

/**
 * SQL Server 会话列表数据结构：{"Names":[...], "Data":[{...}, ...]}。
 *
 * @method array getNames() 获取<p>列名字段。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNames(array $Names) 设置<p>列名字段。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getData() 获取<p>接口返回数据详情。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setData(array $Data) 设置<p>接口返回数据详情。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SqlServerProcessList extends AbstractModel
{
    /**
     * @var array <p>列名字段。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Names;

    /**
     * @var array <p>接口返回数据详情。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Data;

    /**
     * @param array $Names <p>列名字段。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Data <p>接口返回数据详情。</p>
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
        if (array_key_exists("Names",$param) and $param["Names"] !== null) {
            $this->Names = $param["Names"];
        }

        if (array_key_exists("Data",$param) and $param["Data"] !== null) {
            $this->Data = [];
            foreach ($param["Data"] as $key => $value){
                $obj = new SqlServerProcessItem();
                $obj->deserialize($value);
                array_push($this->Data, $obj);
            }
        }
    }
}
