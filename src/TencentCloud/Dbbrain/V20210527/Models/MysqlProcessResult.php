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
 * MySQL 系列产品（mysql/cynosdb/tdstore/dcdb/mariadb）的会话列表结果。
 *
 * @method array getProcessList() 获取<p>实时线程列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProcessList(array $ProcessList) 设置<p>实时线程列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getStatistics() 获取<p>SQL 会话统计信息。仅当请求参数中包含 StatDimensions 时可能返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStatistics(array $Statistics) 设置<p>SQL 会话统计信息。仅当请求参数中包含 StatDimensions 时可能返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ProcessStatistics getProcessStatistics() 获取<p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProcessStatistics(ProcessStatistics $ProcessStatistics) 设置<p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class MysqlProcessResult extends AbstractModel
{
    /**
     * @var array <p>实时线程列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProcessList;

    /**
     * @var array <p>SQL 会话统计信息。仅当请求参数中包含 StatDimensions 时可能返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Statistics;

    /**
     * @var ProcessStatistics <p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProcessStatistics;

    /**
     * @param array $ProcessList <p>实时线程列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $Statistics <p>SQL 会话统计信息。仅当请求参数中包含 StatDimensions 时可能返回。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param ProcessStatistics $ProcessStatistics <p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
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
        if (array_key_exists("ProcessList",$param) and $param["ProcessList"] !== null) {
            $this->ProcessList = [];
            foreach ($param["ProcessList"] as $key => $value){
                $obj = new MySqlProcessItem();
                $obj->deserialize($value);
                array_push($this->ProcessList, $obj);
            }
        }

        if (array_key_exists("Statistics",$param) and $param["Statistics"] !== null) {
            $this->Statistics = [];
            foreach ($param["Statistics"] as $key => $value){
                $obj = new ProcessStatisticInfo();
                $obj->deserialize($value);
                array_push($this->Statistics, $obj);
            }
        }

        if (array_key_exists("ProcessStatistics",$param) and $param["ProcessStatistics"] !== null) {
            $this->ProcessStatistics = new ProcessStatistics();
            $this->ProcessStatistics->deserialize($param["ProcessStatistics"]);
        }
    }
}
