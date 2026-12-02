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
namespace TencentCloud\Cwp\V20180228\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 密码破解列表实体
 *
 * @method integer getId() 获取<p>唯一Id</p>
 * @method void setId(integer $Id) 设置<p>唯一Id</p>
 * @method string getUuid() 获取<p>主机安全客户端唯一标识UUID</p>
 * @method void setUuid(string $Uuid) 设置<p>主机安全客户端唯一标识UUID</p>
 * @method string getMachineIp() 获取<p>主机ip</p>
 * @method void setMachineIp(string $MachineIp) 设置<p>主机ip</p>
 * @method string getMachineName() 获取<p>主机名</p>
 * @method void setMachineName(string $MachineName) 设置<p>主机名</p>
 * @method string getUserName() 获取<p>用户名</p>
 * @method void setUserName(string $UserName) 设置<p>用户名</p>
 * @method string getSrcIp() 获取<p>来源ip</p>
 * @method void setSrcIp(string $SrcIp) 设置<p>来源ip</p>
 * @method string getStatus() 获取<p>SUCCESS：破解成功；FAILED：破解失败</p>
 * @method void setStatus(string $Status) 设置<p>SUCCESS：破解成功；FAILED：破解失败</p>
 * @method integer getCountry() 获取<p>国家id</p>
 * @method void setCountry(integer $Country) 设置<p>国家id</p>
 * @method integer getCity() 获取<p>城市id</p>
 * @method void setCity(integer $City) 设置<p>城市id</p>
 * @method integer getProvince() 获取<p>省份id</p>
 * @method void setProvince(integer $Province) 设置<p>省份id</p>
 * @method string getCreateTime() 获取<p>创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
 * @method integer getBanStatus() 获取<p>0 -未阻断(客户端版本过低或阻断尝试下发中（10秒内会更新阻断状态）。)<br>1 -阻断(本次已完成。)<br>2 -阻断失败(服务暂不可用，本次未成功阻断。)<br>3 -不阻断(来源 IP 为内网 IP，为降低误拦本次未阻断。)<br>4 -不阻断(可用区不支持阻断)<br>10-阻断中<br>81-不阻断(未开启自动阻断。)<br>82-不阻断(主机防护版本不支持阻断。)<br>83-不阻断(来源 IP 命中用户白名单。)<br>86-不阻断(来源 IP 命中智能过白（威胁情报白名单），为降低误拦本次未阻断。)<br>87-不阻断(客户端离线，无法下发阻断。)<br>88-不阻断(来源 IP 命中智能过白（归属于本账号下的公网IP），为降低误拦本次未阻断。)<br>89-不阻断(来源 IP 为 IPv6，暂不支持阻断。)<br>90-不阻断(来源 IP 命中智能过白（影响客户广度较低），为降低误拦本次未阻断。)</p>
 * @method void setBanStatus(integer $BanStatus) 设置<p>0 -未阻断(客户端版本过低或阻断尝试下发中（10秒内会更新阻断状态）。)<br>1 -阻断(本次已完成。)<br>2 -阻断失败(服务暂不可用，本次未成功阻断。)<br>3 -不阻断(来源 IP 为内网 IP，为降低误拦本次未阻断。)<br>4 -不阻断(可用区不支持阻断)<br>10-阻断中<br>81-不阻断(未开启自动阻断。)<br>82-不阻断(主机防护版本不支持阻断。)<br>83-不阻断(来源 IP 命中用户白名单。)<br>86-不阻断(来源 IP 命中智能过白（威胁情报白名单），为降低误拦本次未阻断。)<br>87-不阻断(客户端离线，无法下发阻断。)<br>88-不阻断(来源 IP 命中智能过白（归属于本账号下的公网IP），为降低误拦本次未阻断。)<br>89-不阻断(来源 IP 为 IPv6，暂不支持阻断。)<br>90-不阻断(来源 IP 命中智能过白（影响客户广度较低），为降低误拦本次未阻断。)</p>
 * @method integer getEventType() 获取<p>事件类型：200-暴力破解事件，300-暴力破解成功事件（页面展示），400-暴力破解不存在的账号事件</p>
 * @method void setEventType(integer $EventType) 设置<p>事件类型：200-暴力破解事件，300-暴力破解成功事件（页面展示），400-暴力破解不存在的账号事件</p>
 * @method integer getCount() 获取<p>发生次数</p>
 * @method void setCount(integer $Count) 设置<p>发生次数</p>
 * @method string getQuuid() 获取<p>机器UUID</p>
 * @method void setQuuid(string $Quuid) 设置<p>机器UUID</p>
 * @method boolean getIsProVersion() 获取<p>是否为专业版（true/false）</p>
 * @method void setIsProVersion(boolean $IsProVersion) 设置<p>是否为专业版（true/false）</p>
 * @method string getProtocol() 获取<p>被攻击的服务的用户名</p>
 * @method void setProtocol(string $Protocol) 设置<p>被攻击的服务的用户名</p>
 * @method integer getPort() 获取<p>端口</p>
 * @method void setPort(integer $Port) 设置<p>端口</p>
 * @method string getModifyTime() 获取<p>最近攻击时间</p>
 * @method void setModifyTime(string $ModifyTime) 设置<p>最近攻击时间</p>
 * @method string getInstanceId() 获取<p>实例ID</p>
 * @method void setInstanceId(string $InstanceId) 设置<p>实例ID</p>
 * @method integer getDataStatus() 获取<p>0：待处理，1：忽略，5：已处理，6：加入白名单</p>
 * @method void setDataStatus(integer $DataStatus) 设置<p>0：待处理，1：忽略，5：已处理，6：加入白名单</p>
 * @method MachineExtraInfo getMachineExtraInfo() 获取<p>附加信息</p>
 * @method void setMachineExtraInfo(MachineExtraInfo $MachineExtraInfo) 设置<p>附加信息</p>
 * @method string getLocation() 获取<p>地理位置中文名</p>
 * @method void setLocation(string $Location) 设置<p>地理位置中文名</p>
 * @method integer getRiskLevel() 获取<p>威胁等级：0低危，1中危，2高危</p>
 * @method void setRiskLevel(integer $RiskLevel) 设置<p>威胁等级：0低危，1中危，2高危</p>
 * @method integer getDataFrom() 获取<p>事件来源：0--阻断规则，1--威胁情报</p>
 * @method void setDataFrom(integer $DataFrom) 设置<p>事件来源：0--阻断规则，1--威胁情报</p>
 * @method string getAttackStatusDesc() 获取<p>破解状态说明</p>
 * @method void setAttackStatusDesc(string $AttackStatusDesc) 设置<p>破解状态说明</p>
 * @method string getBanExpiredTime() 获取<p>阻断过期时间（仅阻断中事件有效）</p>
 * @method void setBanExpiredTime(string $BanExpiredTime) 设置<p>阻断过期时间（仅阻断中事件有效）</p>
 * @method IPAnalyse getIPAnalyse() 获取<p>IP分析</p>
 * @method void setIPAnalyse(IPAnalyse $IPAnalyse) 设置<p>IP分析</p>
 * @method string getMachineType() 获取<p>机器类型</p>
 * @method void setMachineType(string $MachineType) 设置<p>机器类型</p>
 */
class BruteAttackInfo extends AbstractModel
{
    /**
     * @var integer <p>唯一Id</p>
     */
    public $Id;

    /**
     * @var string <p>主机安全客户端唯一标识UUID</p>
     */
    public $Uuid;

    /**
     * @var string <p>主机ip</p>
     */
    public $MachineIp;

    /**
     * @var string <p>主机名</p>
     */
    public $MachineName;

    /**
     * @var string <p>用户名</p>
     */
    public $UserName;

    /**
     * @var string <p>来源ip</p>
     */
    public $SrcIp;

    /**
     * @var string <p>SUCCESS：破解成功；FAILED：破解失败</p>
     */
    public $Status;

    /**
     * @var integer <p>国家id</p>
     */
    public $Country;

    /**
     * @var integer <p>城市id</p>
     */
    public $City;

    /**
     * @var integer <p>省份id</p>
     */
    public $Province;

    /**
     * @var string <p>创建时间</p>
     */
    public $CreateTime;

    /**
     * @var integer <p>0 -未阻断(客户端版本过低或阻断尝试下发中（10秒内会更新阻断状态）。)<br>1 -阻断(本次已完成。)<br>2 -阻断失败(服务暂不可用，本次未成功阻断。)<br>3 -不阻断(来源 IP 为内网 IP，为降低误拦本次未阻断。)<br>4 -不阻断(可用区不支持阻断)<br>10-阻断中<br>81-不阻断(未开启自动阻断。)<br>82-不阻断(主机防护版本不支持阻断。)<br>83-不阻断(来源 IP 命中用户白名单。)<br>86-不阻断(来源 IP 命中智能过白（威胁情报白名单），为降低误拦本次未阻断。)<br>87-不阻断(客户端离线，无法下发阻断。)<br>88-不阻断(来源 IP 命中智能过白（归属于本账号下的公网IP），为降低误拦本次未阻断。)<br>89-不阻断(来源 IP 为 IPv6，暂不支持阻断。)<br>90-不阻断(来源 IP 命中智能过白（影响客户广度较低），为降低误拦本次未阻断。)</p>
     */
    public $BanStatus;

    /**
     * @var integer <p>事件类型：200-暴力破解事件，300-暴力破解成功事件（页面展示），400-暴力破解不存在的账号事件</p>
     */
    public $EventType;

    /**
     * @var integer <p>发生次数</p>
     */
    public $Count;

    /**
     * @var string <p>机器UUID</p>
     */
    public $Quuid;

    /**
     * @var boolean <p>是否为专业版（true/false）</p>
     */
    public $IsProVersion;

    /**
     * @var string <p>被攻击的服务的用户名</p>
     */
    public $Protocol;

    /**
     * @var integer <p>端口</p>
     */
    public $Port;

    /**
     * @var string <p>最近攻击时间</p>
     */
    public $ModifyTime;

    /**
     * @var string <p>实例ID</p>
     */
    public $InstanceId;

    /**
     * @var integer <p>0：待处理，1：忽略，5：已处理，6：加入白名单</p>
     */
    public $DataStatus;

    /**
     * @var MachineExtraInfo <p>附加信息</p>
     */
    public $MachineExtraInfo;

    /**
     * @var string <p>地理位置中文名</p>
     */
    public $Location;

    /**
     * @var integer <p>威胁等级：0低危，1中危，2高危</p>
     */
    public $RiskLevel;

    /**
     * @var integer <p>事件来源：0--阻断规则，1--威胁情报</p>
     */
    public $DataFrom;

    /**
     * @var string <p>破解状态说明</p>
     */
    public $AttackStatusDesc;

    /**
     * @var string <p>阻断过期时间（仅阻断中事件有效）</p>
     */
    public $BanExpiredTime;

    /**
     * @var IPAnalyse <p>IP分析</p>
     */
    public $IPAnalyse;

    /**
     * @var string <p>机器类型</p>
     */
    public $MachineType;

    /**
     * @param integer $Id <p>唯一Id</p>
     * @param string $Uuid <p>主机安全客户端唯一标识UUID</p>
     * @param string $MachineIp <p>主机ip</p>
     * @param string $MachineName <p>主机名</p>
     * @param string $UserName <p>用户名</p>
     * @param string $SrcIp <p>来源ip</p>
     * @param string $Status <p>SUCCESS：破解成功；FAILED：破解失败</p>
     * @param integer $Country <p>国家id</p>
     * @param integer $City <p>城市id</p>
     * @param integer $Province <p>省份id</p>
     * @param string $CreateTime <p>创建时间</p>
     * @param integer $BanStatus <p>0 -未阻断(客户端版本过低或阻断尝试下发中（10秒内会更新阻断状态）。)<br>1 -阻断(本次已完成。)<br>2 -阻断失败(服务暂不可用，本次未成功阻断。)<br>3 -不阻断(来源 IP 为内网 IP，为降低误拦本次未阻断。)<br>4 -不阻断(可用区不支持阻断)<br>10-阻断中<br>81-不阻断(未开启自动阻断。)<br>82-不阻断(主机防护版本不支持阻断。)<br>83-不阻断(来源 IP 命中用户白名单。)<br>86-不阻断(来源 IP 命中智能过白（威胁情报白名单），为降低误拦本次未阻断。)<br>87-不阻断(客户端离线，无法下发阻断。)<br>88-不阻断(来源 IP 命中智能过白（归属于本账号下的公网IP），为降低误拦本次未阻断。)<br>89-不阻断(来源 IP 为 IPv6，暂不支持阻断。)<br>90-不阻断(来源 IP 命中智能过白（影响客户广度较低），为降低误拦本次未阻断。)</p>
     * @param integer $EventType <p>事件类型：200-暴力破解事件，300-暴力破解成功事件（页面展示），400-暴力破解不存在的账号事件</p>
     * @param integer $Count <p>发生次数</p>
     * @param string $Quuid <p>机器UUID</p>
     * @param boolean $IsProVersion <p>是否为专业版（true/false）</p>
     * @param string $Protocol <p>被攻击的服务的用户名</p>
     * @param integer $Port <p>端口</p>
     * @param string $ModifyTime <p>最近攻击时间</p>
     * @param string $InstanceId <p>实例ID</p>
     * @param integer $DataStatus <p>0：待处理，1：忽略，5：已处理，6：加入白名单</p>
     * @param MachineExtraInfo $MachineExtraInfo <p>附加信息</p>
     * @param string $Location <p>地理位置中文名</p>
     * @param integer $RiskLevel <p>威胁等级：0低危，1中危，2高危</p>
     * @param integer $DataFrom <p>事件来源：0--阻断规则，1--威胁情报</p>
     * @param string $AttackStatusDesc <p>破解状态说明</p>
     * @param string $BanExpiredTime <p>阻断过期时间（仅阻断中事件有效）</p>
     * @param IPAnalyse $IPAnalyse <p>IP分析</p>
     * @param string $MachineType <p>机器类型</p>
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
        if (array_key_exists("Id",$param) and $param["Id"] !== null) {
            $this->Id = $param["Id"];
        }

        if (array_key_exists("Uuid",$param) and $param["Uuid"] !== null) {
            $this->Uuid = $param["Uuid"];
        }

        if (array_key_exists("MachineIp",$param) and $param["MachineIp"] !== null) {
            $this->MachineIp = $param["MachineIp"];
        }

        if (array_key_exists("MachineName",$param) and $param["MachineName"] !== null) {
            $this->MachineName = $param["MachineName"];
        }

        if (array_key_exists("UserName",$param) and $param["UserName"] !== null) {
            $this->UserName = $param["UserName"];
        }

        if (array_key_exists("SrcIp",$param) and $param["SrcIp"] !== null) {
            $this->SrcIp = $param["SrcIp"];
        }

        if (array_key_exists("Status",$param) and $param["Status"] !== null) {
            $this->Status = $param["Status"];
        }

        if (array_key_exists("Country",$param) and $param["Country"] !== null) {
            $this->Country = $param["Country"];
        }

        if (array_key_exists("City",$param) and $param["City"] !== null) {
            $this->City = $param["City"];
        }

        if (array_key_exists("Province",$param) and $param["Province"] !== null) {
            $this->Province = $param["Province"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("BanStatus",$param) and $param["BanStatus"] !== null) {
            $this->BanStatus = $param["BanStatus"];
        }

        if (array_key_exists("EventType",$param) and $param["EventType"] !== null) {
            $this->EventType = $param["EventType"];
        }

        if (array_key_exists("Count",$param) and $param["Count"] !== null) {
            $this->Count = $param["Count"];
        }

        if (array_key_exists("Quuid",$param) and $param["Quuid"] !== null) {
            $this->Quuid = $param["Quuid"];
        }

        if (array_key_exists("IsProVersion",$param) and $param["IsProVersion"] !== null) {
            $this->IsProVersion = $param["IsProVersion"];
        }

        if (array_key_exists("Protocol",$param) and $param["Protocol"] !== null) {
            $this->Protocol = $param["Protocol"];
        }

        if (array_key_exists("Port",$param) and $param["Port"] !== null) {
            $this->Port = $param["Port"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("DataStatus",$param) and $param["DataStatus"] !== null) {
            $this->DataStatus = $param["DataStatus"];
        }

        if (array_key_exists("MachineExtraInfo",$param) and $param["MachineExtraInfo"] !== null) {
            $this->MachineExtraInfo = new MachineExtraInfo();
            $this->MachineExtraInfo->deserialize($param["MachineExtraInfo"]);
        }

        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("RiskLevel",$param) and $param["RiskLevel"] !== null) {
            $this->RiskLevel = $param["RiskLevel"];
        }

        if (array_key_exists("DataFrom",$param) and $param["DataFrom"] !== null) {
            $this->DataFrom = $param["DataFrom"];
        }

        if (array_key_exists("AttackStatusDesc",$param) and $param["AttackStatusDesc"] !== null) {
            $this->AttackStatusDesc = $param["AttackStatusDesc"];
        }

        if (array_key_exists("BanExpiredTime",$param) and $param["BanExpiredTime"] !== null) {
            $this->BanExpiredTime = $param["BanExpiredTime"];
        }

        if (array_key_exists("IPAnalyse",$param) and $param["IPAnalyse"] !== null) {
            $this->IPAnalyse = new IPAnalyse();
            $this->IPAnalyse->deserialize($param["IPAnalyse"]);
        }

        if (array_key_exists("MachineType",$param) and $param["MachineType"] !== null) {
            $this->MachineType = $param["MachineType"];
        }
    }
}
