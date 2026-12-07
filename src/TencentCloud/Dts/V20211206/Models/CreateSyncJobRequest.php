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
namespace TencentCloud\Dts\V20211206\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateSyncJob请求参数结构体
 *
 * @method string getSrcDatabaseType() 获取<p>源端数据库类型,如mysql,mariadb,percona,postgresql,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
 * @method void setSrcDatabaseType(string $SrcDatabaseType) 设置<p>源端数据库类型,如mysql,mariadb,percona,postgresql,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
 * @method string getSrcRegion() 获取<p>源端数据库所在地域,如ap-guangzhou</p>
 * @method void setSrcRegion(string $SrcRegion) 设置<p>源端数据库所在地域,如ap-guangzhou</p>
 * @method string getDstDatabaseType() 获取<p>目标端数据库类型,如mysql,mariadb,percona,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,kafka,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
 * @method void setDstDatabaseType(string $DstDatabaseType) 设置<p>目标端数据库类型,如mysql,mariadb,percona,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,kafka,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
 * @method string getDstRegion() 获取<p>目标端数据库所在地域,如ap-guangzhou</p>
 * @method void setDstRegion(string $DstRegion) 设置<p>目标端数据库所在地域,如ap-guangzhou</p>
 * @method string getPayMode() 获取<p>付款类型, 如：PrePay(表示包年包月)、PostPay(表示按时按量)</p>
 * @method void setPayMode(string $PayMode) 设置<p>付款类型, 如：PrePay(表示包年包月)、PostPay(表示按时按量)</p>
 * @method string getSpecification() 获取<p>同步任务规格，Standard:标准版，目前仅支持Standard规格。</p>
 * @method void setSpecification(string $Specification) 设置<p>同步任务规格，Standard:标准版，目前仅支持Standard规格。</p>
 * @method integer getTimeSpan() 获取<p>购买时长（单位：月），当PayMode值为PrePay则此项配置有意义，默认为1月，取值范围为[1,100]</p>
 * @method void setTimeSpan(integer $TimeSpan) 设置<p>购买时长（单位：月），当PayMode值为PrePay则此项配置有意义，默认为1月，取值范围为[1,100]</p>
 * @method array getTags() 获取<p>标签信息</p>
 * @method void setTags(array $Tags) 设置<p>标签信息</p>
 * @method integer getCount() 获取<p>一次购买的同步任务数量，取值范围为[1, 10]，默认为1</p>
 * @method void setCount(integer $Count) 设置<p>一次购买的同步任务数量，取值范围为[1, 10]，默认为1</p>
 * @method integer getAutoRenew() 获取<p>自动续费标识，当PayMode值为PrePay则此项配置有意义，取值为：1（表示自动续费）、0（不自动续费，默认为此值）</p>
 * @method void setAutoRenew(integer $AutoRenew) 设置<p>自动续费标识，当PayMode值为PrePay则此项配置有意义，取值为：1（表示自动续费）、0（不自动续费，默认为此值）</p>
 * @method string getInstanceClass() 获取<p>同步链路规格，如micro,small,medium,large，默认为medium</p>
 * @method void setInstanceClass(string $InstanceClass) 设置<p>同步链路规格，如micro,small,medium,large，默认为medium</p>
 * @method string getJobName() 获取<p>同步任务名称，长度限制为[1,128]</p>
 * @method void setJobName(string $JobName) 设置<p>同步任务名称，长度限制为[1,128]</p>
 * @method string getSyncTopology() 获取<p>同步拓扑，取值为twoWay时Count须为2，创建正向、反向两条链路，JobIds返回2个id，配置任务时传主任务id。仅支持mysql、cynosdbmysql两两组合的同地域链路。</p><p>枚举值：</p><ul><li>oneWay： 单向同步，默认值</li><li>twoWay： 双向同步</li></ul>
 * @method void setSyncTopology(string $SyncTopology) 设置<p>同步拓扑，取值为twoWay时Count须为2，创建正向、反向两条链路，JobIds返回2个id，配置任务时传主任务id。仅支持mysql、cynosdbmysql两两组合的同地域链路。</p><p>枚举值：</p><ul><li>oneWay： 单向同步，默认值</li><li>twoWay： 双向同步</li></ul>
 * @method string getExistedJobId() 获取<p>创建类似任务的现有任务Id</p>
 * @method void setExistedJobId(string $ExistedJobId) 设置<p>创建类似任务的现有任务Id</p>
 * @method string getPurchaseMode() 获取<p>购买模式，默认为buyFirst。取值为configFirst时不产生费用，仅创建一个待支付的同步任务并返回任务id，规格、付费模式、时长、标签等在确认购买时再指定。</p><p>枚举值：</p><ul><li>configFirst： 先配置后购买</li><li>buyFirst： 先购买后配置，默认值</li></ul>
 * @method void setPurchaseMode(string $PurchaseMode) 设置<p>购买模式，默认为buyFirst。取值为configFirst时不产生费用，仅创建一个待支付的同步任务并返回任务id，规格、付费模式、时长、标签等在确认购买时再指定。</p><p>枚举值：</p><ul><li>configFirst： 先配置后购买</li><li>buyFirst： 先购买后配置，默认值</li></ul>
 * @method integer getSrcShardCount() 获取<p>源端实例的已购分片数，取值范围为[1,128]。源端为TDSQL MySQL版且按分片计费时必填，其他情况无需传入</p>
 * @method void setSrcShardCount(integer $SrcShardCount) 设置<p>源端实例的已购分片数，取值范围为[1,128]。源端为TDSQL MySQL版且按分片计费时必填，其他情况无需传入</p>
 */
class CreateSyncJobRequest extends AbstractModel
{
    /**
     * @var string <p>源端数据库类型,如mysql,mariadb,percona,postgresql,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
     */
    public $SrcDatabaseType;

    /**
     * @var string <p>源端数据库所在地域,如ap-guangzhou</p>
     */
    public $SrcRegion;

    /**
     * @var string <p>目标端数据库类型,如mysql,mariadb,percona,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,kafka,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
     */
    public $DstDatabaseType;

    /**
     * @var string <p>目标端数据库所在地域,如ap-guangzhou</p>
     */
    public $DstRegion;

    /**
     * @var string <p>付款类型, 如：PrePay(表示包年包月)、PostPay(表示按时按量)</p>
     */
    public $PayMode;

    /**
     * @var string <p>同步任务规格，Standard:标准版，目前仅支持Standard规格。</p>
     */
    public $Specification;

    /**
     * @var integer <p>购买时长（单位：月），当PayMode值为PrePay则此项配置有意义，默认为1月，取值范围为[1,100]</p>
     */
    public $TimeSpan;

    /**
     * @var array <p>标签信息</p>
     */
    public $Tags;

    /**
     * @var integer <p>一次购买的同步任务数量，取值范围为[1, 10]，默认为1</p>
     */
    public $Count;

    /**
     * @var integer <p>自动续费标识，当PayMode值为PrePay则此项配置有意义，取值为：1（表示自动续费）、0（不自动续费，默认为此值）</p>
     */
    public $AutoRenew;

    /**
     * @var string <p>同步链路规格，如micro,small,medium,large，默认为medium</p>
     */
    public $InstanceClass;

    /**
     * @var string <p>同步任务名称，长度限制为[1,128]</p>
     */
    public $JobName;

    /**
     * @var string <p>同步拓扑，取值为twoWay时Count须为2，创建正向、反向两条链路，JobIds返回2个id，配置任务时传主任务id。仅支持mysql、cynosdbmysql两两组合的同地域链路。</p><p>枚举值：</p><ul><li>oneWay： 单向同步，默认值</li><li>twoWay： 双向同步</li></ul>
     */
    public $SyncTopology;

    /**
     * @var string <p>创建类似任务的现有任务Id</p>
     */
    public $ExistedJobId;

    /**
     * @var string <p>购买模式，默认为buyFirst。取值为configFirst时不产生费用，仅创建一个待支付的同步任务并返回任务id，规格、付费模式、时长、标签等在确认购买时再指定。</p><p>枚举值：</p><ul><li>configFirst： 先配置后购买</li><li>buyFirst： 先购买后配置，默认值</li></ul>
     */
    public $PurchaseMode;

    /**
     * @var integer <p>源端实例的已购分片数，取值范围为[1,128]。源端为TDSQL MySQL版且按分片计费时必填，其他情况无需传入</p>
     */
    public $SrcShardCount;

    /**
     * @param string $SrcDatabaseType <p>源端数据库类型,如mysql,mariadb,percona,postgresql,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
     * @param string $SrcRegion <p>源端数据库所在地域,如ap-guangzhou</p>
     * @param string $DstDatabaseType <p>目标端数据库类型,如mysql,mariadb,percona,cynosdbmysql(表示TDSQL-C MySQL),tdpg(TDSQL PostgreSQL版),tdsqlmysql,kafka,tdstore(表示TDSQL TDStore版),redis等。</p><p>枚举值：</p><ul><li>mysql： mysql类型数据库</li></ul>
     * @param string $DstRegion <p>目标端数据库所在地域,如ap-guangzhou</p>
     * @param string $PayMode <p>付款类型, 如：PrePay(表示包年包月)、PostPay(表示按时按量)</p>
     * @param string $Specification <p>同步任务规格，Standard:标准版，目前仅支持Standard规格。</p>
     * @param integer $TimeSpan <p>购买时长（单位：月），当PayMode值为PrePay则此项配置有意义，默认为1月，取值范围为[1,100]</p>
     * @param array $Tags <p>标签信息</p>
     * @param integer $Count <p>一次购买的同步任务数量，取值范围为[1, 10]，默认为1</p>
     * @param integer $AutoRenew <p>自动续费标识，当PayMode值为PrePay则此项配置有意义，取值为：1（表示自动续费）、0（不自动续费，默认为此值）</p>
     * @param string $InstanceClass <p>同步链路规格，如micro,small,medium,large，默认为medium</p>
     * @param string $JobName <p>同步任务名称，长度限制为[1,128]</p>
     * @param string $SyncTopology <p>同步拓扑，取值为twoWay时Count须为2，创建正向、反向两条链路，JobIds返回2个id，配置任务时传主任务id。仅支持mysql、cynosdbmysql两两组合的同地域链路。</p><p>枚举值：</p><ul><li>oneWay： 单向同步，默认值</li><li>twoWay： 双向同步</li></ul>
     * @param string $ExistedJobId <p>创建类似任务的现有任务Id</p>
     * @param string $PurchaseMode <p>购买模式，默认为buyFirst。取值为configFirst时不产生费用，仅创建一个待支付的同步任务并返回任务id，规格、付费模式、时长、标签等在确认购买时再指定。</p><p>枚举值：</p><ul><li>configFirst： 先配置后购买</li><li>buyFirst： 先购买后配置，默认值</li></ul>
     * @param integer $SrcShardCount <p>源端实例的已购分片数，取值范围为[1,128]。源端为TDSQL MySQL版且按分片计费时必填，其他情况无需传入</p>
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
        if (array_key_exists("SrcDatabaseType",$param) and $param["SrcDatabaseType"] !== null) {
            $this->SrcDatabaseType = $param["SrcDatabaseType"];
        }

        if (array_key_exists("SrcRegion",$param) and $param["SrcRegion"] !== null) {
            $this->SrcRegion = $param["SrcRegion"];
        }

        if (array_key_exists("DstDatabaseType",$param) and $param["DstDatabaseType"] !== null) {
            $this->DstDatabaseType = $param["DstDatabaseType"];
        }

        if (array_key_exists("DstRegion",$param) and $param["DstRegion"] !== null) {
            $this->DstRegion = $param["DstRegion"];
        }

        if (array_key_exists("PayMode",$param) and $param["PayMode"] !== null) {
            $this->PayMode = $param["PayMode"];
        }

        if (array_key_exists("Specification",$param) and $param["Specification"] !== null) {
            $this->Specification = $param["Specification"];
        }

        if (array_key_exists("TimeSpan",$param) and $param["TimeSpan"] !== null) {
            $this->TimeSpan = $param["TimeSpan"];
        }

        if (array_key_exists("Tags",$param) and $param["Tags"] !== null) {
            $this->Tags = [];
            foreach ($param["Tags"] as $key => $value){
                $obj = new TagItem();
                $obj->deserialize($value);
                array_push($this->Tags, $obj);
            }
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("AutoRenew",$param) and $param["AutoRenew"] !== null) {
            $this->AutoRenew = $param["AutoRenew"];
        }

        if (array_key_exists("InstanceClass",$param) and $param["InstanceClass"] !== null) {
            $this->InstanceClass = $param["InstanceClass"];
        }

        if (array_key_exists("JobName",$param) and $param["JobName"] !== null) {
            $this->JobName = $param["JobName"];
        }

        if (array_key_exists("SyncTopology",$param) and $param["SyncTopology"] !== null) {
            $this->SyncTopology = $param["SyncTopology"];
        }

        if (array_key_exists("ExistedJobId",$param) and $param["ExistedJobId"] !== null) {
            $this->ExistedJobId = $param["ExistedJobId"];
        }

        if (array_key_exists("PurchaseMode",$param) and $param["PurchaseMode"] !== null) {
            $this->PurchaseMode = $param["PurchaseMode"];
        }

        if (array_key_exists("SrcShardCount",$param) and $param["SrcShardCount"] !== null) {
            $this->SrcShardCount = $param["SrcShardCount"];
        }
    }
}
