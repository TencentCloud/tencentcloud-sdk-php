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

namespace TencentCloud\Tdmysql\V20211122;

use TencentCloud\Common\AbstractClient;
use TencentCloud\Common\Profile\ClientProfile;
use TencentCloud\Common\Credential;
use TencentCloud\Tdmysql\V20211122\Models as Models;

/**
 * @method Models\BreakStandbyDBInstanceRelationResponse BreakStandbyDBInstanceRelation(Models\BreakStandbyDBInstanceRelationRequest $req) 本接口（BreakStandbyDBInstanceRelation）用于提供断开灾备实例主备连接功能
 * @method Models\CancelIsolateDBInstancesResponse CancelIsolateDBInstances(Models\CancelIsolateDBInstancesRequest $req) 本接口（CancelIsolateDBInstances）提供批量解除隔离实例功能
 * @method Models\CreateCloneInstanceResponse CreateCloneInstance(Models\CreateCloneInstanceRequest $req) 本接口（CreateCloneInstance）提供创建克隆实例功能
 * @method Models\CreateDBInstancesResponse CreateDBInstances(Models\CreateDBInstancesRequest $req) 本接口（CreateDBInstances）提供批量创建实例功能
 * @method Models\CreateDBSBackupResponse CreateDBSBackup(Models\CreateDBSBackupRequest $req) 创建实例手工备份  CreateDBSBackup
 * @method Models\CreateStandbyDBInstanceResponse CreateStandbyDBInstance(Models\CreateStandbyDBInstanceRequest $req) 本接口（CreateStandbyDBInstances）提供批量创建灾备实例功能
 * @method Models\CreateUsersResponse CreateUsers(Models\CreateUsersRequest $req) 本接口（CreateUsers）用于批量创建用户
 * @method Models\DeleteDBSBackupSetsResponse DeleteDBSBackupSets(Models\DeleteDBSBackupSetsRequest $req) 删除实例手工备份 DeleteDBSBackupSets
 * @method Models\DeleteUsersResponse DeleteUsers(Models\DeleteUsersRequest $req) 本接口（DeleteUsers）用于批量删除用户
 * @method Models\DescribeDBCharsetsResponse DescribeDBCharsets(Models\DescribeDBCharsetsRequest $req) 本接口（DescribeDBCharsets）提供查询支持字符集功能
 * @method Models\DescribeDBEnginesResponse DescribeDBEngines(Models\DescribeDBEnginesRequest $req) 本接口（DescribeDBEngines）用于获取DB引擎版本列表
 * @method Models\DescribeDBInstanceDetailResponse DescribeDBInstanceDetail(Models\DescribeDBInstanceDetailRequest $req) 本接口（DescribeDBInstanceDetail）提供查询实例详情功能
 * @method Models\DescribeDBInstancesResponse DescribeDBInstances(Models\DescribeDBInstancesRequest $req) 本接口（DescribeDBInstances）提供查询实例列表功能
 * @method Models\DescribeDBParametersResponse DescribeDBParameters(Models\DescribeDBParametersRequest $req) 本接口（DescribeDBParameters）用于获取实例的当前参数设置。
 * @method Models\DescribeDBSArchiveLogsResponse DescribeDBSArchiveLogs(Models\DescribeDBSArchiveLogsRequest $req) 查询实例归档日志列表 DescribeDBSArchiveLogs
 * @method Models\DescribeDBSAvailableRecoveryTimeResponse DescribeDBSAvailableRecoveryTime(Models\DescribeDBSAvailableRecoveryTimeRequest $req) 获取可恢复时间 DescribeDBSAvailableRecoveryTime
 * @method Models\DescribeDBSBackupPolicyResponse DescribeDBSBackupPolicy(Models\DescribeDBSBackupPolicyRequest $req) 查询实例备份策略 DescribeDBSBackupPolicy
 * @method Models\DescribeDBSBackupSetsResponse DescribeDBSBackupSets(Models\DescribeDBSBackupSetsRequest $req) 查询实例备份集信息 DescribeDBSBackupSets
 * @method Models\DescribeDBSBackupStatisticsResponse DescribeDBSBackupStatistics(Models\DescribeDBSBackupStatisticsRequest $req) 查询实例备份空间概览 DescribeDBSBackupStatistics
 * @method Models\DescribeDBSBackupStatisticsDetailResponse DescribeDBSBackupStatisticsDetail(Models\DescribeDBSBackupStatisticsDetailRequest $req) 查询备份集统计详情 DescribeDBSBackupStatisticsDetail
 * @method Models\DescribeDBSCloneInstancesResponse DescribeDBSCloneInstances(Models\DescribeDBSCloneInstancesRequest $req) 查询实例克隆列表 DescribeDBSCloneInstances
 * @method Models\DescribeDBSecurityGroupsResponse DescribeDBSecurityGroups(Models\DescribeDBSecurityGroupsRequest $req) 本接口（DescribeDBSecurityGroups）用于查询实例安全组信息
 * @method Models\DescribeDatabaseObjectsResponse DescribeDatabaseObjects(Models\DescribeDatabaseObjectsRequest $req) 本接口（DescribeDatabaseObjects）用于查询云数据库实例的数据库中的对象列表，包含表、存储过程、视图和函数。
 * @method Models\DescribeDatabasesResponse DescribeDatabases(Models\DescribeDatabasesRequest $req) 本接口（DescribeDatabases）用于查询云数据库实例的数据库列表。
 * @method Models\DescribeFlowResponse DescribeFlow(Models\DescribeFlowRequest $req) 本接口（DescribeFlow）用于查询异步任务流程状态
 * @method Models\DescribeFlowTypesResponse DescribeFlowTypes(Models\DescribeFlowTypesRequest $req) 本接口（DescribeFlowTypes）用于获取所有任务类型
 * @method Models\DescribeInstanceDataReservedSpaceResponse DescribeInstanceDataReservedSpace(Models\DescribeInstanceDataReservedSpaceRequest $req) 本接口（DescribeInstanceDataReservedSpace）提供查询实例数据保留空间
 * @method Models\DescribeInstanceSSLStatusResponse DescribeInstanceSSLStatus(Models\DescribeInstanceSSLStatusRequest $req) 本接口（DescribeInstanceSSLStatus）提供实例SSL状态查询
 * @method Models\DescribeMaintenanceWindowResponse DescribeMaintenanceWindow(Models\DescribeMaintenanceWindowRequest $req) 查询维护时间窗口配置
 * @method Models\DescribePasswordComplexityResponse DescribePasswordComplexity(Models\DescribePasswordComplexityRequest $req) 查询实例的密码复杂度
 * @method Models\DescribeSaleInfoResponse DescribeSaleInfo(Models\DescribeSaleInfoRequest $req) 本接口（DescribeSaleInfo）提供查询可用售卖地域功能
 * @method Models\DescribeSlowLogsResponse DescribeSlowLogs(Models\DescribeSlowLogsRequest $req) 本接口提供查询慢日志功能
 * @method Models\DescribeSpecsResponse DescribeSpecs(Models\DescribeSpecsRequest $req) 本接口（DescribeSpecs）提供查询售卖规格功能
 * @method Models\DescribeStandbyDBInstanceRelationDetailResponse DescribeStandbyDBInstanceRelationDetail(Models\DescribeStandbyDBInstanceRelationDetailRequest $req) 本接口（DescribeStandbyDBinstanceRelations）用于查询实例灾备连接关系
 * @method Models\DescribeUserPrivilegesResponse DescribeUserPrivileges(Models\DescribeUserPrivilegesRequest $req) 本接口（DescribeUserPrivileges）提供查询用户的权限功能
 * @method Models\DescribeUsersResponse DescribeUsers(Models\DescribeUsersRequest $req) 本接口（DescribeUsers）提供查询用户列表功能
 * @method Models\DestroyInstancesResponse DestroyInstances(Models\DestroyInstancesRequest $req) 本接口（DestroyInstances）提供批量销毁实例功能
 * @method Models\ExpandInstanceResponse ExpandInstance(Models\ExpandInstanceRequest $req) 本接口（ExpandInstance）提供横向扩容实例功能
 * @method Models\IsolateDBInstanceResponse IsolateDBInstance(Models\IsolateDBInstanceRequest $req) 本接口（IsolateDBInstance）提供批量隔离实例功能
 * @method Models\ModifyAutoRenewFlagResponse ModifyAutoRenewFlag(Models\ModifyAutoRenewFlagRequest $req) 本接口（ModifyAutoRenewFlag）用于修改自动续费标志
 * @method Models\ModifyDBInstanceResponse ModifyDBInstance(Models\ModifyDBInstanceRequest $req) 本接口（ModifyDBInstance）提供通用变配实例功能，合并纵向变配（UpgradeInstance）和横向变配（ExpandInstance）的能力，支持CPU/内存/磁盘/节点数/可用区/存储类型的复合变更。支持DryRun预检查模式，可在不实际执行变配的情况下获取变配计划。
 * @method Models\ModifyDBInstanceSecurityGroupsResponse ModifyDBInstanceSecurityGroups(Models\ModifyDBInstanceSecurityGroupsRequest $req) 本接口（ModifyDBInstanceSecurityGroups）用于修改云数据库安全组
 * @method Models\ModifyDBInstanceVPortResponse ModifyDBInstanceVPort(Models\ModifyDBInstanceVPortRequest $req) 本接口(ModifyDBInstanceVPort)修改实例VPC端口
 * @method Models\ModifyDBParametersResponse ModifyDBParameters(Models\ModifyDBParametersRequest $req) 本接口（ModifyDBParameters）用于修改实例参数。
 * @method Models\ModifyDBSBackupPolicyResponse ModifyDBSBackupPolicy(Models\ModifyDBSBackupPolicyRequest $req) 修改实例备份策略 ModifyDBSBackupPolicy
 * @method Models\ModifyDBSBackupSetCommentResponse ModifyDBSBackupSetComment(Models\ModifyDBSBackupSetCommentRequest $req) 修改实例备份备注 ModifyDBSBackupSetComment
 * @method Models\ModifyInstanceDataReservedSpaceResponse ModifyInstanceDataReservedSpace(Models\ModifyInstanceDataReservedSpaceRequest $req) 本接口（ModifyInstanceDataReservedSpace）提供修改实例数据保留空间
 * @method Models\ModifyInstanceNameResponse ModifyInstanceName(Models\ModifyInstanceNameRequest $req) 本接口（ModifyInstanceName）提供修改实例名称功能
 * @method Models\ModifyInstanceNetworkResponse ModifyInstanceNetwork(Models\ModifyInstanceNetworkRequest $req) 本接口（ModifyInstanceNetwork）用于修改实例所属网络
 * @method Models\ModifyInstanceSSLStatusResponse ModifyInstanceSSLStatus(Models\ModifyInstanceSSLStatusRequest $req) 本接口（ModifyInstanceSSLStatus）提供开关实例SSL的功能
 * @method Models\ModifyMaintenanceWindowResponse ModifyMaintenanceWindow(Models\ModifyMaintenanceWindowRequest $req) 新增/修改实例维护时间窗口配置
 * @method Models\ModifyPasswordComplexityResponse ModifyPasswordComplexity(Models\ModifyPasswordComplexityRequest $req) 修改密码复杂度
 * @method Models\ModifyUserPrivilegesResponse ModifyUserPrivileges(Models\ModifyUserPrivilegesRequest $req) 本接口(ModifyPrivileges)修改用户权限
 * @method Models\ResetDbaAdminPrivilegesResponse ResetDbaAdminPrivileges(Models\ResetDbaAdminPrivilegesRequest $req) 重置dbaadmin账号权限
 * @method Models\ResetUsersPasswordResponse ResetUsersPassword(Models\ResetUsersPasswordRequest $req) 本接口（ResetUsersPassword）用于批量重置用户密码
 * @method Models\RestartDBInstancesResponse RestartDBInstances(Models\RestartDBInstancesRequest $req) 本接口（RestartDBInstances）用于重启数据库实例
 * @method Models\UpgradeInstanceResponse UpgradeInstance(Models\UpgradeInstanceRequest $req) 本接口（UpgradeInstance）提供纵向扩容实例功能
 */

class TdmysqlClient extends AbstractClient
{
    /**
     * @var string
     */
    protected $endpoint = "tdmysql.tencentcloudapi.com";

    /**
     * @var string
     */
    protected $service = "tdmysql";

    /**
     * @var string
     */
    protected $version = "2021-11-22";

    /**
     * @param Credential $credential
     * @param string $region
     * @param ClientProfile|null $profile
     * @throws TencentCloudSDKException
     */
    function __construct($credential, $region, $profile=null)
    {
        parent::__construct($this->endpoint, $this->version, $credential, $region, $profile);
    }

    public function returnResponse($action, $response)
    {
        $respClass = "TencentCloud"."\\".ucfirst("tdmysql")."\\"."V20211122\\Models"."\\".ucfirst($action)."Response";
        $obj = new $respClass();
        $obj->deserialize($response);
        return $obj;
    }
}
