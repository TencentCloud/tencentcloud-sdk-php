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
namespace TencentCloud\Dlc\V20210125\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 数据源信息
 *
 * @method integer getId() 获取<p>数据源数字Id</p>
 * @method void setId(integer $Id) 设置<p>数据源数字Id</p>
 * @method string getDatasourceConnectionId() 获取<p>数据源字符串Id</p>
 * @method void setDatasourceConnectionId(string $DatasourceConnectionId) 设置<p>数据源字符串Id</p>
 * @method string getDatasourceConnectionName() 获取<p>数据源名称</p>
 * @method void setDatasourceConnectionName(string $DatasourceConnectionName) 设置<p>数据源名称</p>
 * @method string getDatasourceConnectionDesc() 获取<p>数据源描述</p>
 * @method void setDatasourceConnectionDesc(string $DatasourceConnectionDesc) 设置<p>数据源描述</p>
 * @method string getDatasourceConnectionType() 获取<p>数据源类型，支持DataLakeCatalog、IcebergCatalog、Result、Mysql、HiveCos、HiveHdfs</p>
 * @method void setDatasourceConnectionType(string $DatasourceConnectionType) 设置<p>数据源类型，支持DataLakeCatalog、IcebergCatalog、Result、Mysql、HiveCos、HiveHdfs</p>
 * @method DatasourceConnectionConfig getDatasourceConnectionConfig() 获取<p>数据源属性</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceConnectionConfig(DatasourceConnectionConfig $DatasourceConnectionConfig) 设置<p>数据源属性</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getState() 获取<p>数据源状态：0（初始化）、1（成功）、-1（已删除）、-2（失败）、-3（删除中）</p>
 * @method void setState(integer $State) 设置<p>数据源状态：0（初始化）、1（成功）、-1（已删除）、-2（失败）、-3（删除中）</p>
 * @method string getRegion() 获取<p>地域</p>
 * @method void setRegion(string $Region) 设置<p>地域</p>
 * @method string getAppId() 获取<p>用户AppId</p>
 * @method void setAppId(string $AppId) 设置<p>用户AppId</p>
 * @method string getCreateTime() 获取<p>数据源创建时间</p>
 * @method void setCreateTime(string $CreateTime) 设置<p>数据源创建时间</p>
 * @method string getUpdateTime() 获取<p>数据源最近一次更新时间</p>
 * @method void setUpdateTime(string $UpdateTime) 设置<p>数据源最近一次更新时间</p>
 * @method string getMessage() 获取<p>数据源同步失败原因</p>
 * @method void setMessage(string $Message) 设置<p>数据源同步失败原因</p>
 * @method array getDataEngines() 获取<p>数据源绑定的计算引擎信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataEngines(array $DataEngines) 设置<p>数据源绑定的计算引擎信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUserAlias() 获取<p>创建人</p>
 * @method void setUserAlias(string $UserAlias) 设置<p>创建人</p>
 * @method array getNetworkConnectionSet() 获取<p>网络配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNetworkConnectionSet(array $NetworkConnectionSet) 设置<p>网络配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getConnectivityState() 获取<p>连通性状态：0（未测试，默认）、1（正常）、2（失败）</p>
 * @method void setConnectivityState(integer $ConnectivityState) 设置<p>连通性状态：0（未测试，默认）、1（正常）、2（失败）</p>
 * @method string getConnectivityTips() 获取<p>连通性测试提示信息</p>
 * @method void setConnectivityTips(string $ConnectivityTips) 设置<p>连通性测试提示信息</p>
 * @method array getCustomConfig() 获取<p>自定义参数</p>
 * @method void setCustomConfig(array $CustomConfig) 设置<p>自定义参数</p>
 * @method boolean getAllowRollback() 获取<p>是否允许回退</p>
 * @method void setAllowRollback(boolean $AllowRollback) 设置<p>是否允许回退</p>
 * @method integer getCatalogTenantType() 获取<p>当前 Catalog 场景的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
 * @method void setCatalogTenantType(integer $CatalogTenantType) 设置<p>当前 Catalog 场景的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
 * @method boolean getSupportTccMultiTenant() 获取<p>是否支持多租</p>
 * @method void setSupportTccMultiTenant(boolean $SupportTccMultiTenant) 设置<p>是否支持多租</p>
 */
class DatasourceConnectionInfo extends AbstractModel
{
    /**
     * @var integer <p>数据源数字Id</p>
     */
    public $Id;

    /**
     * @var string <p>数据源字符串Id</p>
     */
    public $DatasourceConnectionId;

    /**
     * @var string <p>数据源名称</p>
     */
    public $DatasourceConnectionName;

    /**
     * @var string <p>数据源描述</p>
     */
    public $DatasourceConnectionDesc;

    /**
     * @var string <p>数据源类型，支持DataLakeCatalog、IcebergCatalog、Result、Mysql、HiveCos、HiveHdfs</p>
     */
    public $DatasourceConnectionType;

    /**
     * @var DatasourceConnectionConfig <p>数据源属性</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceConnectionConfig;

    /**
     * @var integer <p>数据源状态：0（初始化）、1（成功）、-1（已删除）、-2（失败）、-3（删除中）</p>
     */
    public $State;

    /**
     * @var string <p>地域</p>
     */
    public $Region;

    /**
     * @var string <p>用户AppId</p>
     */
    public $AppId;

    /**
     * @var string <p>数据源创建时间</p>
     */
    public $CreateTime;

    /**
     * @var string <p>数据源最近一次更新时间</p>
     */
    public $UpdateTime;

    /**
     * @var string <p>数据源同步失败原因</p>
     */
    public $Message;

    /**
     * @var array <p>数据源绑定的计算引擎信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataEngines;

    /**
     * @var string <p>创建人</p>
     */
    public $UserAlias;

    /**
     * @var array <p>网络配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $NetworkConnectionSet;

    /**
     * @var integer <p>连通性状态：0（未测试，默认）、1（正常）、2（失败）</p>
     */
    public $ConnectivityState;

    /**
     * @var string <p>连通性测试提示信息</p>
     */
    public $ConnectivityTips;

    /**
     * @var array <p>自定义参数</p>
     */
    public $CustomConfig;

    /**
     * @var boolean <p>是否允许回退</p>
     */
    public $AllowRollback;

    /**
     * @var integer <p>当前 Catalog 场景的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
     */
    public $CatalogTenantType;

    /**
     * @var boolean <p>是否支持多租</p>
     */
    public $SupportTccMultiTenant;

    /**
     * @param integer $Id <p>数据源数字Id</p>
     * @param string $DatasourceConnectionId <p>数据源字符串Id</p>
     * @param string $DatasourceConnectionName <p>数据源名称</p>
     * @param string $DatasourceConnectionDesc <p>数据源描述</p>
     * @param string $DatasourceConnectionType <p>数据源类型，支持DataLakeCatalog、IcebergCatalog、Result、Mysql、HiveCos、HiveHdfs</p>
     * @param DatasourceConnectionConfig $DatasourceConnectionConfig <p>数据源属性</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $State <p>数据源状态：0（初始化）、1（成功）、-1（已删除）、-2（失败）、-3（删除中）</p>
     * @param string $Region <p>地域</p>
     * @param string $AppId <p>用户AppId</p>
     * @param string $CreateTime <p>数据源创建时间</p>
     * @param string $UpdateTime <p>数据源最近一次更新时间</p>
     * @param string $Message <p>数据源同步失败原因</p>
     * @param array $DataEngines <p>数据源绑定的计算引擎信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $UserAlias <p>创建人</p>
     * @param array $NetworkConnectionSet <p>网络配置列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ConnectivityState <p>连通性状态：0（未测试，默认）、1（正常）、2（失败）</p>
     * @param string $ConnectivityTips <p>连通性测试提示信息</p>
     * @param array $CustomConfig <p>自定义参数</p>
     * @param boolean $AllowRollback <p>是否允许回退</p>
     * @param integer $CatalogTenantType <p>当前 Catalog 场景的租户类型</p><p>枚举值：</p><ul><li>0： Hybris</li><li>1： TCC单租</li><li>2： TCC多租</li></ul>
     * @param boolean $SupportTccMultiTenant <p>是否支持多租</p>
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

        if (array_key_exists("DatasourceConnectionId",$param) and $param["DatasourceConnectionId"] !== null) {
            $this->DatasourceConnectionId = $param["DatasourceConnectionId"];
        }

        if (array_key_exists("DatasourceConnectionName",$param) and $param["DatasourceConnectionName"] !== null) {
            $this->DatasourceConnectionName = $param["DatasourceConnectionName"];
        }

        if (array_key_exists("DatasourceConnectionDesc",$param) and $param["DatasourceConnectionDesc"] !== null) {
            $this->DatasourceConnectionDesc = $param["DatasourceConnectionDesc"];
        }

        if (array_key_exists("DatasourceConnectionType",$param) and $param["DatasourceConnectionType"] !== null) {
            $this->DatasourceConnectionType = $param["DatasourceConnectionType"];
        }

        if (array_key_exists("DatasourceConnectionConfig",$param) and $param["DatasourceConnectionConfig"] !== null) {
            $this->DatasourceConnectionConfig = new DatasourceConnectionConfig();
            $this->DatasourceConnectionConfig->deserialize($param["DatasourceConnectionConfig"]);
        }

        if (array_key_exists("State",$param) and $param["State"] !== null) {
            $this->State = $param["State"];
        }

        if (array_key_exists("Region",$param) and $param["Region"] !== null) {
            $this->Region = $param["Region"];
        }

        if (array_key_exists("AppId",$param) and $param["AppId"] !== null) {
            $this->AppId = $param["AppId"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("UpdateTime",$param) and $param["UpdateTime"] !== null) {
            $this->UpdateTime = $param["UpdateTime"];
        }

        if (array_key_exists("Message",$param) and $param["Message"] !== null) {
            $this->Message = $param["Message"];
        }

        if (array_key_exists("DataEngines",$param) and $param["DataEngines"] !== null) {
            $this->DataEngines = [];
            foreach ($param["DataEngines"] as $key => $value){
                $obj = new DataEngineInfo();
                $obj->deserialize($value);
                array_push($this->DataEngines, $obj);
            }
        }

        if (array_key_exists("UserAlias",$param) and $param["UserAlias"] !== null) {
            $this->UserAlias = $param["UserAlias"];
        }

        if (array_key_exists("NetworkConnectionSet",$param) and $param["NetworkConnectionSet"] !== null) {
            $this->NetworkConnectionSet = [];
            foreach ($param["NetworkConnectionSet"] as $key => $value){
                $obj = new NetworkConnection();
                $obj->deserialize($value);
                array_push($this->NetworkConnectionSet, $obj);
            }
        }

        if (array_key_exists("ConnectivityState",$param) and $param["ConnectivityState"] !== null) {
            $this->ConnectivityState = $param["ConnectivityState"];
        }

        if (array_key_exists("ConnectivityTips",$param) and $param["ConnectivityTips"] !== null) {
            $this->ConnectivityTips = $param["ConnectivityTips"];
        }

        if (array_key_exists("CustomConfig",$param) and $param["CustomConfig"] !== null) {
            $this->CustomConfig = [];
            foreach ($param["CustomConfig"] as $key => $value){
                $obj = new CustomConfig();
                $obj->deserialize($value);
                array_push($this->CustomConfig, $obj);
            }
        }

        if (array_key_exists("AllowRollback",$param) and $param["AllowRollback"] !== null) {
            $this->AllowRollback = $param["AllowRollback"];
        }

        if (array_key_exists("CatalogTenantType",$param) and $param["CatalogTenantType"] !== null) {
            $this->CatalogTenantType = $param["CatalogTenantType"];
        }

        if (array_key_exists("SupportTccMultiTenant",$param) and $param["SupportTccMultiTenant"] !== null) {
            $this->SupportTccMultiTenant = $param["SupportTccMultiTenant"];
        }
    }
}
