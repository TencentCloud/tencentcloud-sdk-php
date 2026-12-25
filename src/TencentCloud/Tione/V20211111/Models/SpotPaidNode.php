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
namespace TencentCloud\Tione\V20211111\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 竞价类型节点购买参数
 *
 * @method string getInstanceChargeType() 获取<p>计费类型, 竞价默认写SPOTPAID</p>
 * @method void setInstanceChargeType(string $InstanceChargeType) 设置<p>计费类型, 竞价默认写SPOTPAID</p>
 * @method Placement getPlacement() 获取<p>实例所属可用区</p>
 * @method void setPlacement(Placement $Placement) 设置<p>实例所属可用区</p>
 * @method string getInstanceType() 获取<p>实例机型, S5.LARGE4</p>
 * @method void setInstanceType(string $InstanceType) 设置<p>实例机型, S5.LARGE4</p>
 * @method SystemDisk getSystemDisk() 获取<p>实例系统盘配置信息</p>
 * @method void setSystemDisk(SystemDisk $SystemDisk) 设置<p>实例系统盘配置信息</p>
 * @method array getDataDisks() 获取<p>实例数据盘配置信息</p>
 * @method void setDataDisks(array $DataDisks) 设置<p>实例数据盘配置信息</p>
 * @method VirtualPrivateCloud getVirtualPrivateCloud() 获取<p>私有网络相关信息配置</p>
 * @method void setVirtualPrivateCloud(VirtualPrivateCloud $VirtualPrivateCloud) 设置<p>私有网络相关信息配置</p>
 * @method InternetAccessible getInternetAccessible() 获取<p>网络带宽相关信息配置</p>
 * @method void setInternetAccessible(InternetAccessible $InternetAccessible) 设置<p>网络带宽相关信息配置</p>
 * @method integer getInstanceCount() 获取<p>购买实例数量</p>
 * @method void setInstanceCount(integer $InstanceCount) 设置<p>购买实例数量</p>
 * @method InstanceMarketOptions getInstanceMarketOptions() 获取<p>实例计费参数</p>
 * @method void setInstanceMarketOptions(InstanceMarketOptions $InstanceMarketOptions) 设置<p>实例计费参数</p>
 * @method string getHpcClusterId() 获取<p>高性能计算集群ID</p>
 * @method void setHpcClusterId(string $HpcClusterId) 设置<p>高性能计算集群ID</p>
 * @method array getSecurityGroupIds() 获取<p>实例所属安全组</p>
 * @method void setSecurityGroupIds(array $SecurityGroupIds) 设置<p>实例所属安全组</p>
 * @method boolean getAutoRenew() 获取<p>是否自动续买</p>
 * @method void setAutoRenew(boolean $AutoRenew) 设置<p>是否自动续买</p>
 * @method string getInstanceName() 获取<p>实例名称模板</p>
 * @method void setInstanceName(string $InstanceName) 设置<p>实例名称模板</p>
 */
class SpotPaidNode extends AbstractModel
{
    /**
     * @var string <p>计费类型, 竞价默认写SPOTPAID</p>
     */
    public $InstanceChargeType;

    /**
     * @var Placement <p>实例所属可用区</p>
     */
    public $Placement;

    /**
     * @var string <p>实例机型, S5.LARGE4</p>
     */
    public $InstanceType;

    /**
     * @var SystemDisk <p>实例系统盘配置信息</p>
     */
    public $SystemDisk;

    /**
     * @var array <p>实例数据盘配置信息</p>
     */
    public $DataDisks;

    /**
     * @var VirtualPrivateCloud <p>私有网络相关信息配置</p>
     */
    public $VirtualPrivateCloud;

    /**
     * @var InternetAccessible <p>网络带宽相关信息配置</p>
     */
    public $InternetAccessible;

    /**
     * @var integer <p>购买实例数量</p>
     */
    public $InstanceCount;

    /**
     * @var InstanceMarketOptions <p>实例计费参数</p>
     */
    public $InstanceMarketOptions;

    /**
     * @var string <p>高性能计算集群ID</p>
     */
    public $HpcClusterId;

    /**
     * @var array <p>实例所属安全组</p>
     */
    public $SecurityGroupIds;

    /**
     * @var boolean <p>是否自动续买</p>
     */
    public $AutoRenew;

    /**
     * @var string <p>实例名称模板</p>
     */
    public $InstanceName;

    /**
     * @param string $InstanceChargeType <p>计费类型, 竞价默认写SPOTPAID</p>
     * @param Placement $Placement <p>实例所属可用区</p>
     * @param string $InstanceType <p>实例机型, S5.LARGE4</p>
     * @param SystemDisk $SystemDisk <p>实例系统盘配置信息</p>
     * @param array $DataDisks <p>实例数据盘配置信息</p>
     * @param VirtualPrivateCloud $VirtualPrivateCloud <p>私有网络相关信息配置</p>
     * @param InternetAccessible $InternetAccessible <p>网络带宽相关信息配置</p>
     * @param integer $InstanceCount <p>购买实例数量</p>
     * @param InstanceMarketOptions $InstanceMarketOptions <p>实例计费参数</p>
     * @param string $HpcClusterId <p>高性能计算集群ID</p>
     * @param array $SecurityGroupIds <p>实例所属安全组</p>
     * @param boolean $AutoRenew <p>是否自动续买</p>
     * @param string $InstanceName <p>实例名称模板</p>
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
        if (array_key_exists("InstanceChargeType",$param) and $param["InstanceChargeType"] !== null) {
            $this->InstanceChargeType = $param["InstanceChargeType"];
        }

        if (array_key_exists("Placement",$param) and $param["Placement"] !== null) {
            $this->Placement = new Placement();
            $this->Placement->deserialize($param["Placement"]);
        }

        if (array_key_exists("InstanceType",$param) and $param["InstanceType"] !== null) {
            $this->InstanceType = $param["InstanceType"];
        }

        if (array_key_exists("SystemDisk",$param) and $param["SystemDisk"] !== null) {
            $this->SystemDisk = new SystemDisk();
            $this->SystemDisk->deserialize($param["SystemDisk"]);
        }

        if (array_key_exists("DataDisks",$param) and $param["DataDisks"] !== null) {
            $this->DataDisks = [];
            foreach ($param["DataDisks"] as $key => $value){
                $obj = new DataDisk();
                $obj->deserialize($value);
                array_push($this->DataDisks, $obj);
            }
        }

        if (array_key_exists("VirtualPrivateCloud",$param) and $param["VirtualPrivateCloud"] !== null) {
            $this->VirtualPrivateCloud = new VirtualPrivateCloud();
            $this->VirtualPrivateCloud->deserialize($param["VirtualPrivateCloud"]);
        }

        if (array_key_exists("InternetAccessible",$param) and $param["InternetAccessible"] !== null) {
            $this->InternetAccessible = new InternetAccessible();
            $this->InternetAccessible->deserialize($param["InternetAccessible"]);
        }

        if (array_key_exists("InstanceCount",$param) and $param["InstanceCount"] !== null) {
            $this->InstanceCount = $param["InstanceCount"];
        }

        if (array_key_exists("InstanceMarketOptions",$param) and $param["InstanceMarketOptions"] !== null) {
            $this->InstanceMarketOptions = new InstanceMarketOptions();
            $this->InstanceMarketOptions->deserialize($param["InstanceMarketOptions"]);
        }

        if (array_key_exists("HpcClusterId",$param) and $param["HpcClusterId"] !== null) {
            $this->HpcClusterId = $param["HpcClusterId"];
        }

        if (array_key_exists("SecurityGroupIds",$param) and $param["SecurityGroupIds"] !== null) {
            $this->SecurityGroupIds = $param["SecurityGroupIds"];
        }

        if (array_key_exists("AutoRenew",$param) and $param["AutoRenew"] !== null) {
            $this->AutoRenew = $param["AutoRenew"];
        }

        if (array_key_exists("InstanceName",$param) and $param["InstanceName"] !== null) {
            $this->InstanceName = $param["InstanceName"];
        }
    }
}
