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
 * 会话统计信息（仅在请求 Statistics=true 时返回）。按 User/Host/DB/SqlTpl/Node 维度返回。
 *
 * @method array getUserStatistics() 获取<p>按用户维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUserStatistics(array $UserStatistics) 设置<p>按用户维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getHostStatistics() 获取<p>按主机维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHostStatistics(array $HostStatistics) 设置<p>按主机维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getDBStatistics() 获取<p>按数据库维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDBStatistics(array $DBStatistics) 设置<p>按数据库维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getSqlTplStatistics() 获取<p>按SQL模板维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlTplStatistics(array $SqlTplStatistics) 设置<p>按SQL模板维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getNodeStatistics() 获取<p>按节点维度的统计列表（仅TDStore产品返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNodeStatistics(array $NodeStatistics) 设置<p>按节点维度的统计列表（仅TDStore产品返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class ProcessStatistics extends AbstractModel
{
    /**
     * @var array <p>按用户维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $UserStatistics;

    /**
     * @var array <p>按主机维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HostStatistics;

    /**
     * @var array <p>按数据库维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DBStatistics;

    /**
     * @var array <p>按SQL模板维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlTplStatistics;

    /**
     * @var array <p>按节点维度的统计列表（仅TDStore产品返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NodeStatistics;

    /**
     * @param array $UserStatistics <p>按用户维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $HostStatistics <p>按主机维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $DBStatistics <p>按数据库维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $SqlTplStatistics <p>按SQL模板维度的统计列表。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $NodeStatistics <p>按节点维度的统计列表（仅TDStore产品返回）。</p>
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
        if (array_key_exists("UserStatistics",$param) and $param["UserStatistics"] !== null) {
            $this->UserStatistics = [];
            foreach ($param["UserStatistics"] as $key => $value){
                $obj = new StatItem();
                $obj->deserialize($value);
                array_push($this->UserStatistics, $obj);
            }
        }

        if (array_key_exists("HostStatistics",$param) and $param["HostStatistics"] !== null) {
            $this->HostStatistics = [];
            foreach ($param["HostStatistics"] as $key => $value){
                $obj = new StatItem();
                $obj->deserialize($value);
                array_push($this->HostStatistics, $obj);
            }
        }

        if (array_key_exists("DBStatistics",$param) and $param["DBStatistics"] !== null) {
            $this->DBStatistics = [];
            foreach ($param["DBStatistics"] as $key => $value){
                $obj = new StatItem();
                $obj->deserialize($value);
                array_push($this->DBStatistics, $obj);
            }
        }

        if (array_key_exists("SqlTplStatistics",$param) and $param["SqlTplStatistics"] !== null) {
            $this->SqlTplStatistics = [];
            foreach ($param["SqlTplStatistics"] as $key => $value){
                $obj = new SqlTplStatItem();
                $obj->deserialize($value);
                array_push($this->SqlTplStatistics, $obj);
            }
        }

        if (array_key_exists("NodeStatistics",$param) and $param["NodeStatistics"] !== null) {
            $this->NodeStatistics = [];
            foreach ($param["NodeStatistics"] as $key => $value){
                $obj = new NodeStatItem();
                $obj->deserialize($value);
                array_push($this->NodeStatistics, $obj);
            }
        }
    }
}
