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
 * SQL Server 产品的会话列表结果。
 *
 * @method SqlServerProcessList getProcessList() 获取<p>会话列表数据。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProcessList(SqlServerProcessList $ProcessList) 设置<p>会话列表数据。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method ProcessStatistics getProcessStatistics() 获取<p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProcessStatistics(ProcessStatistics $ProcessStatistics) 设置<p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SqlServerProcessResult extends AbstractModel
{
    /**
     * @var SqlServerProcessList <p>会话列表数据。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProcessList;

    /**
     * @var ProcessStatistics <p>会话统计信息（仅在请求中 Statistics=true 时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProcessStatistics;

    /**
     * @param SqlServerProcessList $ProcessList <p>会话列表数据。</p>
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
            $this->ProcessList = new SqlServerProcessList();
            $this->ProcessList->deserialize($param["ProcessList"]);
        }

        if (array_key_exists("ProcessStatistics",$param) and $param["ProcessStatistics"] !== null) {
            $this->ProcessStatistics = new ProcessStatistics();
            $this->ProcessStatistics->deserialize($param["ProcessStatistics"]);
        }
    }
}
