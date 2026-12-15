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
 * 会话统计基础项，按 User/Host/DB 维度使用。
 *
 * @method string getUser() 获取<p>用户名（按用户维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUser(string $User) 设置<p>用户名（按用户维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getHost() 获取<p>主机地址（按主机维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHost(string $Host) 设置<p>主机地址（按主机维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDB() 获取<p>数据库名（按数据库维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDB(string $DB) 设置<p>数据库名（按数据库维度统计时返回）。</p>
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
 * @method integer getTimeAvg() 获取<p>平均执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTimeAvg(integer $TimeAvg) 设置<p>平均执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class StatItem extends AbstractModel
{
    /**
     * @var string <p>用户名（按用户维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $User;

    /**
     * @var string <p>主机地址（按主机维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Host;

    /**
     * @var string <p>数据库名（按数据库维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DB;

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
     * @var integer <p>平均执行时间。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TimeAvg;

    /**
     * @param string $User <p>用户名（按用户维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Host <p>主机地址（按主机维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DB <p>数据库名（按数据库维度统计时返回）。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Count <p>总数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $Running <p>活跃数。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $TimeSum <p>总执行时间。</p>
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
        if (array_key_exists("User",$param) and $param["User"] !== null) {
            $this->User = $param["User"];
        }

        if (array_key_exists("Host",$param) and $param["Host"] !== null) {
            $this->Host = $param["Host"];
        }

        if (array_key_exists("DB",$param) and $param["DB"] !== null) {
            $this->DB = $param["DB"];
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

        if (array_key_exists("TimeAvg",$param) and $param["TimeAvg"] !== null) {
            $this->TimeAvg = $param["TimeAvg"];
        }
    }
}
