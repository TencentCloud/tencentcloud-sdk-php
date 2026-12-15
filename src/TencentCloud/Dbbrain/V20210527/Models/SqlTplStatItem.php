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
 * SQL 模板维度的会话统计项。
 *
 * @method string getSqlTpl() 获取<p>SQL模板。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlTpl(string $SqlTpl) 设置<p>SQL模板。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSqlType() 获取<p>SQL类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlType(string $SqlType) 设置<p>SQL类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSqlExample() 获取<p>SQL示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSqlExample(string $SqlExample) 设置<p>SQL示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSchemaExample() 获取<p>Schema示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSchemaExample(string $SchemaExample) 设置<p>Schema示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getCount() 获取<p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCount(integer $Count) 设置<p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getRunning() 获取<p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setRunning(integer $Running) 设置<p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTimeSum() 获取<p>总执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeSum(integer $TimeSum) 设置<p>总执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTimeMax() 获取<p>最大执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeMax(integer $TimeMax) 设置<p>最大执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getTimeAvg() 获取<p>平均执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeAvg(integer $TimeAvg) 设置<p>平均执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class SqlTplStatItem extends AbstractModel
{
    /**
     * @var string <p>SQL模板。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlTpl;

    /**
     * @var string <p>SQL类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlType;

    /**
     * @var string <p>SQL示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SqlExample;

    /**
     * @var string <p>Schema示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $SchemaExample;

    /**
     * @var integer <p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Count;

    /**
     * @var integer <p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Running;

    /**
     * @var integer <p>总执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeSum;

    /**
     * @var integer <p>最大执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeMax;

    /**
     * @var integer <p>平均执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeAvg;

    /**
     * @param string $SqlTpl <p>SQL模板。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SqlType <p>SQL类型。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SqlExample <p>SQL示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $SchemaExample <p>Schema示例。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Count <p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Running <p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TimeSum <p>总执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TimeMax <p>最大执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TimeAvg <p>平均执行时间。</p>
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
        if (array_key_exists("SqlTpl",$param) and $param["SqlTpl"] !== null) {
            $this->SqlTpl = $param["SqlTpl"];
        }

        if (array_key_exists("SqlType",$param) and $param["SqlType"] !== null) {
            $this->SqlType = $param["SqlType"];
        }

        if (array_key_exists("SqlExample",$param) and $param["SqlExample"] !== null) {
            $this->SqlExample = $param["SqlExample"];
        }

        if (array_key_exists("SchemaExample",$param) and $param["SchemaExample"] !== null) {
            $this->SchemaExample = $param["SchemaExample"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("Running",$param) and $param["Running"] !== null) {
            $this->Running = $param["Running"];
        }

        if (array_key_exists("TimeSum",$param) and $param["TimeSum"] !== null) {
            $this->TimeSum = $param["TimeSum"];
        }

        if (array_key_exists("TimeMax",$param) and $param["TimeMax"] !== null) {
            $this->TimeMax = $param["TimeMax"];
        }

        if (array_key_exists("TimeAvg",$param) and $param["TimeAvg"] !== null) {
            $this->TimeAvg = $param["TimeAvg"];
        }
    }
}
