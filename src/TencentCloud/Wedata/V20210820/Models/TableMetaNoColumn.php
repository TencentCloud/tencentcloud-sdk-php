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
namespace TencentCloud\Wedata\V20210820\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 表的元数据信息
 *
 * @method string getTableId() 获取<p>表的全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableId(string $TableId) 设置<p>表的全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableName() 获取<p>表名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableName(string $TableName) 设置<p>表名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableOwnerName() 获取<p>责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableOwnerName(string $TableOwnerName) 设置<p>责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getDatasourceId() 获取<p>数据源全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceId(integer $DatasourceId) 设置<p>数据源全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getClusterName() 获取<p>所属集群名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setClusterName(string $ClusterName) 设置<p>所属集群名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatasourceName() 获取<p>数据源名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceName(string $DatasourceName) 设置<p>数据源名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatabaseName() 获取<p>数据库名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseName(string $DatabaseName) 设置<p>数据库名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTablePath() 获取<p>表路径</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTablePath(string $TablePath) 设置<p>表路径</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableNameCn() 获取<p>表中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableNameCn(string $TableNameCn) 设置<p>表中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getMetastoreId() 获取<p>元数据租户ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetastoreId(integer $MetastoreId) 设置<p>元数据租户ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMetastoreType() 获取<p>技术类型，可用值:HIVE,MYSQL,KAFKA, HBASE</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetastoreType(string $MetastoreType) 设置<p>技术类型，可用值:HIVE,MYSQL,KAFKA, HBASE</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDescription() 获取<p>表描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDescription(string $Description) 设置<p>表描述</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getColumnSeparator() 获取<p>列分隔符</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColumnSeparator(string $ColumnSeparator) 设置<p>列分隔符</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStorageFormat() 获取<p>存储格式</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageFormat(string $StorageFormat) 设置<p>存储格式</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getStorageSize() 获取<p>存储量，字节数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageSize(integer $StorageSize) 设置<p>存储量，字节数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableType() 获取<p>表类型，如hive MANAGED_TABLE;EXTERNAL_TABLE</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableType(string $TableType) 设置<p>表类型，如hive MANAGED_TABLE;EXTERNAL_TABLE</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCreateTime() 获取<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCreateTime(string $CreateTime) 设置<p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getModifyTime() 获取<p>最近数据变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setModifyTime(string $ModifyTime) 设置<p>最近数据变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDdlModifyTime() 获取<p>最近DDL变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDdlModifyTime(string $DdlModifyTime) 设置<p>最近DDL变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLastAccessTime() 获取<p>数据最后访问时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLastAccessTime(string $LastAccessTime) 设置<p>数据最后访问时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectName() 获取<p>所属项目英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectName(string $ProjectName) 设置<p>所属项目英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getBizCatalogIds() 获取<p>所属数据目录id（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBizCatalogIds(array $BizCatalogIds) 设置<p>所属数据目录id（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getBizCatalogNames() 获取<p>所属数据目录（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setBizCatalogNames(array $BizCatalogNames) 设置<p>所属数据目录（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHasFavorite() 获取<p>true已收藏/false表示未收藏状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHasFavorite(boolean $HasFavorite) 设置<p>true已收藏/false表示未收藏状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getStorageSizeWithUnit() 获取<p>存储量，已转为适合的单位展示</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setStorageSizeWithUnit(string $StorageSizeWithUnit) 设置<p>存储量，已转为适合的单位展示</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getInstanceId() 获取<p>数据源引擎的实例ID：如EMR集群实例ID/数据源实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setInstanceId(string $InstanceId) 设置<p>数据源引擎的实例ID：如EMR集群实例ID/数据源实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTechnologyType() 获取<p>数据来源技术类型：HIVE/MYSQL/HBASE/KAFKA等</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTechnologyType(string $TechnologyType) 设置<p>数据来源技术类型：HIVE/MYSQL/HBASE/KAFKA等</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableNameEn() 获取<p>表英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableNameEn(string $TableNameEn) 设置<p>表英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectId() 获取<p>项目Id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectId(string $ProjectId) 设置<p>项目Id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPartitions() 获取<p>Kafka Topic 分区数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartitions(string $Partitions) 设置<p>Kafka Topic 分区数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getReplicationFactor() 获取<p>Kafka Topic 副本数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setReplicationFactor(string $ReplicationFactor) 设置<p>Kafka Topic 副本数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getProjectDisplayName() 获取<p>所属项目英中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectDisplayName(string $ProjectDisplayName) 设置<p>所属项目英中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataModifyTime() 获取<p>数据最后修改时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataModifyTime(string $DataModifyTime) 设置<p>数据最后修改时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getClusterId() 获取<p>集群ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setClusterId(string $ClusterId) 设置<p>集群ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHasAdminAuthority() 获取<p>当前用户是否有管理员权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHasAdminAuthority(boolean $HasAdminAuthority) 设置<p>当前用户是否有管理员权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatasourceDisplayName() 获取<p>数据源展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatasourceDisplayName(string $DatasourceDisplayName) 设置<p>数据源展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDatabaseId() 获取<p>数据库ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDatabaseId(string $DatabaseId) 设置<p>数据库ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getFavoriteCount() 获取<p>租户下对表的收藏总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setFavoriteCount(integer $FavoriteCount) 设置<p>租户下对表的收藏总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getLikeCount() 获取<p>租户下对表的点赞总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLikeCount(integer $LikeCount) 设置<p>租户下对表的点赞总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHasLike() 获取<p>true已点赞/false表示未点赞状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHasLike(boolean $HasLike) 设置<p>true已点赞/false表示未点赞状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method TablePropertyScore getTablePropertyScore() 获取<p>表的资产评分</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTablePropertyScore(TablePropertyScore $TablePropertyScore) 设置<p>表的资产评分</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method TableHeat getTableHeat() 获取<p>表的热度值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableHeat(TableHeat $TableHeat) 设置<p>表的热度值</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerProjectId() 获取<p>数据源ownerProjectId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerProjectId(string $OwnerProjectId) 设置<p>数据源ownerProjectId</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getTableOwnerId() 获取<p>表负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableOwnerId(string $TableOwnerId) 设置<p>表负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataSourceCategory() 获取<p>系统源-CLUSTER, DB-自定义源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataSourceCategory(string $DataSourceCategory) 设置<p>系统源-CLUSTER, DB-自定义源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMetaCrawlType() 获取<p>表采集类型<br>TABLE, VIEW, MANAGED_TABLE(Hive管理表), EXTERNAL_TABLE(Hive外部表), VIRTUAL_VIEW(虚拟视图), MATERIALIZED_VIEW(物化视图), LATERAL_VIEW, INDEX_TABLE(索引表), END_SELECT(查询结构), INSTANCE(中间临时表类型(数据血缘)), CDW(CDW表类型)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetaCrawlType(string $MetaCrawlType) 设置<p>表采集类型<br>TABLE, VIEW, MANAGED_TABLE(Hive管理表), EXTERNAL_TABLE(Hive外部表), VIRTUAL_VIEW(虚拟视图), MATERIALIZED_VIEW(物化视图), LATERAL_VIEW, INDEX_TABLE(索引表), END_SELECT(查询结构), INSTANCE(中间临时表类型(数据血缘)), CDW(CDW表类型)</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getIsView() 获取<p>是否视图</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsView(boolean $IsView) 设置<p>是否视图</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getLocation() 获取<p>存储位置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLocation(string $Location) 设置<p>存储位置</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getLifeCycleTime() 获取<p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLifeCycleTime(integer $LifeCycleTime) 设置<p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getIsPartitionTable() 获取<p>判断是否是分区表1 是 0否</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIsPartitionTable(integer $IsPartitionTable) 设置<p>判断是否是分区表1 是 0否</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getPartitionColumns() 获取<p>分区字段 key</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartitionColumns(array $PartitionColumns) 设置<p>分区字段 key</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDateFormat() 获取<p>分区时间格式：yyyy-MM-dd</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDateFormat(string $DateFormat) 设置<p>分区时间格式：yyyy-MM-dd</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getPartitionExpireDays() 获取<p>生命周期-分区保留天数【分区保留策略时有效】</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPartitionExpireDays(integer $PartitionExpireDays) 设置<p>生命周期-分区保留天数【分区保留策略时有效】</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTableProperties() 获取<p>表附属信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTableProperties(array $TableProperties) 设置<p>表附属信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEnvironment() 获取<p>环境，取值 prod或者 dev</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEnvironment(string $Environment) 设置<p>环境，取值 prod或者 dev</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getSchema() 获取<p>数据库模式</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setSchema(string $Schema) 设置<p>数据库模式</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getCollectDatasourceList() 获取<p>关联数据眼信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCollectDatasourceList(array $CollectDatasourceList) 设置<p>关联数据眼信息</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCollectJobId() 获取<p>采集任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCollectJobId(string $CollectJobId) 设置<p>采集任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getCollectJobName() 获取<p>采集任务名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setCollectJobName(string $CollectJobName) 设置<p>采集任务名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getUrn() 获取<p>数据源urn</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setUrn(string $Urn) 设置<p>数据源urn</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getHasBizPermission() 获取<p>是否有修改业务权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setHasBizPermission(boolean $HasBizPermission) 设置<p>是否有修改业务权限</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getOwnerByEngine() 获取<p>引擎侧创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setOwnerByEngine(string $OwnerByEngine) 设置<p>引擎侧创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getErrorTips() 获取<p>用户无映射账户，请先完成账户映射后再来申请。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setErrorTips(string $ErrorTips) 设置<p>用户无映射账户，请先完成账户映射后再来申请。</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method CreateAndDDLSupport getIfSupportCreateAndDDL() 获取<p>是否支持select or ddl</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setIfSupportCreateAndDDL(CreateAndDDLSupport $IfSupportCreateAndDDL) 设置<p>是否支持select or ddl</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataFromType() 获取<p>资产来源 历史默认值都是CRAWLER</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataFromType(string $DataFromType) 设置<p>资产来源 历史默认值都是CRAWLER</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineOwner() 获取<p>引擎侧责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineOwner(string $EngineOwner) 设置<p>引擎侧责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataLayerUuid() 获取<p>数据分层UUID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataLayerUuid(string $DataLayerUuid) 设置<p>数据分层UUID</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getDataLayerName() 获取<p>数据分层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setDataLayerName(string $DataLayerName) 设置<p>数据分层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getColumnCount() 获取<p>字段数量</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setColumnCount(integer $ColumnCount) 设置<p>字段数量</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method boolean getTablePermissionFlag() 获取<p>权限标记</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTablePermissionFlag(boolean $TablePermissionFlag) 设置<p>权限标记</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAssetStatus() 获取<p>资产状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAssetStatus(integer $AssetStatus) 设置<p>资产状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getAssetLevel() 获取<p>资产等级</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAssetLevel(integer $AssetLevel) 设置<p>资产等级</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAssetCode() 获取<p>资产code</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAssetCode(string $AssetCode) 设置<p>资产code</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getAssetAuditStatus() 获取<p>审批状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setAssetAuditStatus(string $AssetAuditStatus) 设置<p>审批状态</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getPublishedTime() 获取<p>发布时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setPublishedTime(string $PublishedTime) 设置<p>发布时间</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getTagInfoList() 获取<p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setTagInfoList(array $TagInfoList) 设置<p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method array getLabelValueSelections() 获取<p>标签值选择列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setLabelValueSelections(array $LabelValueSelections) 设置<p>标签值选择列表</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getNamespace() 获取<p>命名空间 - 对应TC-Catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setNamespace(string $Namespace) 设置<p>命名空间 - 对应TC-Catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getMetaFrom() 获取<p>Catalog来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setMetaFrom(string $MetaFrom) 设置<p>Catalog来源</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method string getEngineCreator() 获取<p>引擎侧创建者</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setEngineCreator(string $EngineCreator) 设置<p>引擎侧创建者</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method integer getProjectStatus() 获取<p>项目状态：0：禁用，1：启用，-3:禁用中，2：启用中</p>
注意：此字段可能返回 null，表示取不到有效值。
 * @method void setProjectStatus(integer $ProjectStatus) 设置<p>项目状态：0：禁用，1：启用，-3:禁用中，2：启用中</p>
注意：此字段可能返回 null，表示取不到有效值。
 */
class TableMetaNoColumn extends AbstractModel
{
    /**
     * @var string <p>表的全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableId;

    /**
     * @var string <p>表名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableName;

    /**
     * @var string <p>责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableOwnerName;

    /**
     * @var integer <p>数据源全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceId;

    /**
     * @var string <p>所属集群名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ClusterName;

    /**
     * @var string <p>数据源名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceName;

    /**
     * @var string <p>数据库名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseName;

    /**
     * @var string <p>表路径</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TablePath;

    /**
     * @var string <p>表中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableNameCn;

    /**
     * @var integer <p>元数据租户ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetastoreId;

    /**
     * @var string <p>技术类型，可用值:HIVE,MYSQL,KAFKA, HBASE</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetastoreType;

    /**
     * @var string <p>表描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Description;

    /**
     * @var string <p>列分隔符</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColumnSeparator;

    /**
     * @var string <p>存储格式</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageFormat;

    /**
     * @var integer <p>存储量，字节数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageSize;

    /**
     * @var string <p>表类型，如hive MANAGED_TABLE;EXTERNAL_TABLE</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableType;

    /**
     * @var string <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CreateTime;

    /**
     * @var string <p>最近数据变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ModifyTime;

    /**
     * @var string <p>最近DDL变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DdlModifyTime;

    /**
     * @var string <p>数据最后访问时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LastAccessTime;

    /**
     * @var string <p>所属项目英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectName;

    /**
     * @var array <p>所属数据目录id（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BizCatalogIds;

    /**
     * @var array <p>所属数据目录（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $BizCatalogNames;

    /**
     * @var boolean <p>true已收藏/false表示未收藏状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HasFavorite;

    /**
     * @var string <p>存储量，已转为适合的单位展示</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $StorageSizeWithUnit;

    /**
     * @var string <p>数据源引擎的实例ID：如EMR集群实例ID/数据源实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $InstanceId;

    /**
     * @var string <p>数据来源技术类型：HIVE/MYSQL/HBASE/KAFKA等</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TechnologyType;

    /**
     * @var string <p>表英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableNameEn;

    /**
     * @var string <p>项目Id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectId;

    /**
     * @var string <p>Kafka Topic 分区数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Partitions;

    /**
     * @var string <p>Kafka Topic 副本数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ReplicationFactor;

    /**
     * @var string <p>所属项目英中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectDisplayName;

    /**
     * @var string <p>数据最后修改时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataModifyTime;

    /**
     * @var string <p>集群ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ClusterId;

    /**
     * @var boolean <p>当前用户是否有管理员权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HasAdminAuthority;

    /**
     * @var string <p>数据源展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatasourceDisplayName;

    /**
     * @var string <p>数据库ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DatabaseId;

    /**
     * @var integer <p>租户下对表的收藏总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $FavoriteCount;

    /**
     * @var integer <p>租户下对表的点赞总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LikeCount;

    /**
     * @var boolean <p>true已点赞/false表示未点赞状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HasLike;

    /**
     * @var TablePropertyScore <p>表的资产评分</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TablePropertyScore;

    /**
     * @var TableHeat <p>表的热度值</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableHeat;

    /**
     * @var string <p>数据源ownerProjectId</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerProjectId;

    /**
     * @var string <p>表负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableOwnerId;

    /**
     * @var string <p>系统源-CLUSTER, DB-自定义源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataSourceCategory;

    /**
     * @var string <p>表采集类型<br>TABLE, VIEW, MANAGED_TABLE(Hive管理表), EXTERNAL_TABLE(Hive外部表), VIRTUAL_VIEW(虚拟视图), MATERIALIZED_VIEW(物化视图), LATERAL_VIEW, INDEX_TABLE(索引表), END_SELECT(查询结构), INSTANCE(中间临时表类型(数据血缘)), CDW(CDW表类型)</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetaCrawlType;

    /**
     * @var boolean <p>是否视图</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsView;

    /**
     * @var string <p>存储位置</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Location;

    /**
     * @var integer <p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LifeCycleTime;

    /**
     * @var integer <p>判断是否是分区表1 是 0否</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IsPartitionTable;

    /**
     * @var array <p>分区字段 key</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PartitionColumns;

    /**
     * @var string <p>分区时间格式：yyyy-MM-dd</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DateFormat;

    /**
     * @var integer <p>生命周期-分区保留天数【分区保留策略时有效】</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PartitionExpireDays;

    /**
     * @var array <p>表附属信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TableProperties;

    /**
     * @var string <p>环境，取值 prod或者 dev</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Environment;

    /**
     * @var string <p>数据库模式</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Schema;

    /**
     * @var array <p>关联数据眼信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CollectDatasourceList;

    /**
     * @var string <p>采集任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CollectJobId;

    /**
     * @var string <p>采集任务名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $CollectJobName;

    /**
     * @var string <p>数据源urn</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Urn;

    /**
     * @var boolean <p>是否有修改业务权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $HasBizPermission;

    /**
     * @var string <p>引擎侧创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $OwnerByEngine;

    /**
     * @var string <p>用户无映射账户，请先完成账户映射后再来申请。</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ErrorTips;

    /**
     * @var CreateAndDDLSupport <p>是否支持select or ddl</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $IfSupportCreateAndDDL;

    /**
     * @var string <p>资产来源 历史默认值都是CRAWLER</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataFromType;

    /**
     * @var string <p>引擎侧责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineOwner;

    /**
     * @var string <p>数据分层UUID</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataLayerUuid;

    /**
     * @var string <p>数据分层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $DataLayerName;

    /**
     * @var integer <p>字段数量</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ColumnCount;

    /**
     * @var boolean <p>权限标记</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TablePermissionFlag;

    /**
     * @var integer <p>资产状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AssetStatus;

    /**
     * @var integer <p>资产等级</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AssetLevel;

    /**
     * @var string <p>资产code</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AssetCode;

    /**
     * @var string <p>审批状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $AssetAuditStatus;

    /**
     * @var string <p>发布时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $PublishedTime;

    /**
     * @var array <p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $TagInfoList;

    /**
     * @var array <p>标签值选择列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $LabelValueSelections;

    /**
     * @var string <p>命名空间 - 对应TC-Catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $Namespace;

    /**
     * @var string <p>Catalog来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $MetaFrom;

    /**
     * @var string <p>引擎侧创建者</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $EngineCreator;

    /**
     * @var integer <p>项目状态：0：禁用，1：启用，-3:禁用中，2：启用中</p>
注意：此字段可能返回 null，表示取不到有效值。
     */
    public $ProjectStatus;

    /**
     * @param string $TableId <p>表的全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableName <p>表名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableOwnerName <p>责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $DatasourceId <p>数据源全局唯一ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ClusterName <p>所属集群名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatasourceName <p>数据源名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatabaseName <p>数据库名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TablePath <p>表路径</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableNameCn <p>表中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $MetastoreId <p>元数据租户ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MetastoreType <p>技术类型，可用值:HIVE,MYSQL,KAFKA, HBASE</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Description <p>表描述</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ColumnSeparator <p>列分隔符</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StorageFormat <p>存储格式</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $StorageSize <p>存储量，字节数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableType <p>表类型，如hive MANAGED_TABLE;EXTERNAL_TABLE</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CreateTime <p>创建时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ModifyTime <p>最近数据变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DdlModifyTime <p>最近DDL变更时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $LastAccessTime <p>数据最后访问时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectName <p>所属项目英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $BizCatalogIds <p>所属数据目录id（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $BizCatalogNames <p>所属数据目录（可能多个）</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HasFavorite <p>true已收藏/false表示未收藏状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $StorageSizeWithUnit <p>存储量，已转为适合的单位展示</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $InstanceId <p>数据源引擎的实例ID：如EMR集群实例ID/数据源实例ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TechnologyType <p>数据来源技术类型：HIVE/MYSQL/HBASE/KAFKA等</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableNameEn <p>表英文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectId <p>项目Id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Partitions <p>Kafka Topic 分区数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ReplicationFactor <p>Kafka Topic 副本数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ProjectDisplayName <p>所属项目英中文名</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataModifyTime <p>数据最后修改时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ClusterId <p>集群ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HasAdminAuthority <p>当前用户是否有管理员权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatasourceDisplayName <p>数据源展示名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DatabaseId <p>数据库ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $FavoriteCount <p>租户下对表的收藏总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $LikeCount <p>租户下对表的点赞总次数</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HasLike <p>true已点赞/false表示未点赞状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param TablePropertyScore $TablePropertyScore <p>表的资产评分</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param TableHeat $TableHeat <p>表的热度值</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerProjectId <p>数据源ownerProjectId</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $TableOwnerId <p>表负责人ID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataSourceCategory <p>系统源-CLUSTER, DB-自定义源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MetaCrawlType <p>表采集类型<br>TABLE, VIEW, MANAGED_TABLE(Hive管理表), EXTERNAL_TABLE(Hive外部表), VIRTUAL_VIEW(虚拟视图), MATERIALIZED_VIEW(物化视图), LATERAL_VIEW, INDEX_TABLE(索引表), END_SELECT(查询结构), INSTANCE(中间临时表类型(数据血缘)), CDW(CDW表类型)</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $IsView <p>是否视图</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Location <p>存储位置</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $LifeCycleTime <p>生命周期</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $IsPartitionTable <p>判断是否是分区表1 是 0否</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $PartitionColumns <p>分区字段 key</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DateFormat <p>分区时间格式：yyyy-MM-dd</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $PartitionExpireDays <p>生命周期-分区保留天数【分区保留策略时有效】</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TableProperties <p>表附属信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Environment <p>环境，取值 prod或者 dev</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Schema <p>数据库模式</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $CollectDatasourceList <p>关联数据眼信息</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CollectJobId <p>采集任务id</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $CollectJobName <p>采集任务名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Urn <p>数据源urn</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $HasBizPermission <p>是否有修改业务权限</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $OwnerByEngine <p>引擎侧创建人</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $ErrorTips <p>用户无映射账户，请先完成账户映射后再来申请。</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param CreateAndDDLSupport $IfSupportCreateAndDDL <p>是否支持select or ddl</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataFromType <p>资产来源 历史默认值都是CRAWLER</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineOwner <p>引擎侧责任人</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataLayerUuid <p>数据分层UUID</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $DataLayerName <p>数据分层名称</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ColumnCount <p>字段数量</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param boolean $TablePermissionFlag <p>权限标记</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AssetStatus <p>资产状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $AssetLevel <p>资产等级</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AssetCode <p>资产code</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $AssetAuditStatus <p>审批状态</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $PublishedTime <p>发布时间</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $TagInfoList <p>标签列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param array $LabelValueSelections <p>标签值选择列表</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $Namespace <p>命名空间 - 对应TC-Catalog</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $MetaFrom <p>Catalog来源</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param string $EngineCreator <p>引擎侧创建者</p>
注意：此字段可能返回 null，表示取不到有效值。
     * @param integer $ProjectStatus <p>项目状态：0：禁用，1：启用，-3:禁用中，2：启用中</p>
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
        if (array_key_exists("TableId",$param) and $param["TableId"] !== null) {
            $this->TableId = $param["TableId"];
        }

        if (array_key_exists("TableName",$param) and $param["TableName"] !== null) {
            $this->TableName = $param["TableName"];
        }

        if (array_key_exists("TableOwnerName",$param) and $param["TableOwnerName"] !== null) {
            $this->TableOwnerName = $param["TableOwnerName"];
        }

        if (array_key_exists("DatasourceId",$param) and $param["DatasourceId"] !== null) {
            $this->DatasourceId = $param["DatasourceId"];
        }

        if (array_key_exists("ClusterName",$param) and $param["ClusterName"] !== null) {
            $this->ClusterName = $param["ClusterName"];
        }

        if (array_key_exists("DatasourceName",$param) and $param["DatasourceName"] !== null) {
            $this->DatasourceName = $param["DatasourceName"];
        }

        if (array_key_exists("DatabaseName",$param) and $param["DatabaseName"] !== null) {
            $this->DatabaseName = $param["DatabaseName"];
        }

        if (array_key_exists("TablePath",$param) and $param["TablePath"] !== null) {
            $this->TablePath = $param["TablePath"];
        }

        if (array_key_exists("TableNameCn",$param) and $param["TableNameCn"] !== null) {
            $this->TableNameCn = $param["TableNameCn"];
        }

        if (array_key_exists("MetastoreId",$param) and $param["MetastoreId"] !== null) {
            $this->MetastoreId = $param["MetastoreId"];
        }

        if (array_key_exists("MetastoreType",$param) and $param["MetastoreType"] !== null) {
            $this->MetastoreType = $param["MetastoreType"];
        }

        if (array_key_exists("Description",$param) and $param["Description"] !== null) {
            $this->Description = $param["Description"];
        }

        if (array_key_exists("ColumnSeparator",$param) and $param["ColumnSeparator"] !== null) {
            $this->ColumnSeparator = $param["ColumnSeparator"];
        }

        if (array_key_exists("StorageFormat",$param) and $param["StorageFormat"] !== null) {
            $this->StorageFormat = $param["StorageFormat"];
        }

        if (array_key_exists("StorageSize",$param) and $param["StorageSize"] !== null) {
            $this->StorageSize = $param["StorageSize"];
        }

        if (array_key_exists("TableType",$param) and $param["TableType"] !== null) {
            $this->TableType = $param["TableType"];
        }

        if (array_key_exists("CreateTime",$param) and $param["CreateTime"] !== null) {
            $this->CreateTime = $param["CreateTime"];
        }

        if (array_key_exists("ModifyTime",$param) and $param["ModifyTime"] !== null) {
            $this->ModifyTime = $param["ModifyTime"];
        }

        if (array_key_exists("DdlModifyTime",$param) and $param["DdlModifyTime"] !== null) {
            $this->DdlModifyTime = $param["DdlModifyTime"];
        }

        if (array_key_exists("LastAccessTime",$param) and $param["LastAccessTime"] !== null) {
            $this->LastAccessTime = $param["LastAccessTime"];
        }

        if (array_key_exists("ProjectName",$param) and $param["ProjectName"] !== null) {
            $this->ProjectName = $param["ProjectName"];
        }

        if (array_key_exists("BizCatalogIds",$param) and $param["BizCatalogIds"] !== null) {
            $this->BizCatalogIds = $param["BizCatalogIds"];
        }

        if (array_key_exists("BizCatalogNames",$param) and $param["BizCatalogNames"] !== null) {
            $this->BizCatalogNames = $param["BizCatalogNames"];
        }

        if (array_key_exists("HasFavorite",$param) and $param["HasFavorite"] !== null) {
            $this->HasFavorite = $param["HasFavorite"];
        }

        if (array_key_exists("StorageSizeWithUnit",$param) and $param["StorageSizeWithUnit"] !== null) {
            $this->StorageSizeWithUnit = $param["StorageSizeWithUnit"];
        }

        if (array_key_exists("InstanceId",$param) and $param["InstanceId"] !== null) {
            $this->InstanceId = $param["InstanceId"];
        }

        if (array_key_exists("TechnologyType",$param) and $param["TechnologyType"] !== null) {
            $this->TechnologyType = $param["TechnologyType"];
        }

        if (array_key_exists("TableNameEn",$param) and $param["TableNameEn"] !== null) {
            $this->TableNameEn = $param["TableNameEn"];
        }

        if (array_key_exists("ProjectId",$param) and $param["ProjectId"] !== null) {
            $this->ProjectId = $param["ProjectId"];
        }

        if (array_key_exists("Partitions",$param) and $param["Partitions"] !== null) {
            $this->Partitions = $param["Partitions"];
        }

        if (array_key_exists("ReplicationFactor",$param) and $param["ReplicationFactor"] !== null) {
            $this->ReplicationFactor = $param["ReplicationFactor"];
        }

        if (array_key_exists("ProjectDisplayName",$param) and $param["ProjectDisplayName"] !== null) {
            $this->ProjectDisplayName = $param["ProjectDisplayName"];
        }

        if (array_key_exists("DataModifyTime",$param) and $param["DataModifyTime"] !== null) {
            $this->DataModifyTime = $param["DataModifyTime"];
        }

        if (array_key_exists("ClusterId",$param) and $param["ClusterId"] !== null) {
            $this->ClusterId = $param["ClusterId"];
        }

        if (array_key_exists("HasAdminAuthority",$param) and $param["HasAdminAuthority"] !== null) {
            $this->HasAdminAuthority = $param["HasAdminAuthority"];
        }

        if (array_key_exists("DatasourceDisplayName",$param) and $param["DatasourceDisplayName"] !== null) {
            $this->DatasourceDisplayName = $param["DatasourceDisplayName"];
        }

        if (array_key_exists("DatabaseId",$param) and $param["DatabaseId"] !== null) {
            $this->DatabaseId = $param["DatabaseId"];
        }

        if (array_key_exists("FavoriteCount",$param) and $param["FavoriteCount"] !== null) {
            $this->FavoriteCount = $param["FavoriteCount"];
        }

        if (array_key_exists("LikeCount",$param) and $param["LikeCount"] !== null) {
            $this->LikeCount = $param["LikeCount"];
        }

        if (array_key_exists("HasLike",$param) and $param["HasLike"] !== null) {
            $this->HasLike = $param["HasLike"];
        }

        if (array_key_exists("TablePropertyScore",$param) and $param["TablePropertyScore"] !== null) {
            $this->TablePropertyScore = new TablePropertyScore();
            $this->TablePropertyScore->deserialize($param["TablePropertyScore"]);
        }

        if (array_key_exists("TableHeat",$param) and $param["TableHeat"] !== null) {
            $this->TableHeat = new TableHeat();
            $this->TableHeat->deserialize($param["TableHeat"]);
        }

        if (array_key_exists("OwnerProjectId",$param) and $param["OwnerProjectId"] !== null) {
            $this->OwnerProjectId = $param["OwnerProjectId"];
        }

        if (array_key_exists("TableOwnerId",$param) and $param["TableOwnerId"] !== null) {
            $this->TableOwnerId = $param["TableOwnerId"];
        }

        if (array_key_exists("DataSourceCategory",$param) and $param["DataSourceCategory"] !== null) {
            $this->DataSourceCategory = $param["DataSourceCategory"];
        }

        if (array_key_exists("MetaCrawlType",$param) and $param["MetaCrawlType"] !== null) {
            $this->MetaCrawlType = $param["MetaCrawlType"];
        }

        if (array_key_exists("IsView",$param) and $param["IsView"] !== null) {
            $this->IsView = $param["IsView"];
        }

        if (array_key_exists("Location",$param) and $param["Location"] !== null) {
            $this->Location = $param["Location"];
        }

        if (array_key_exists("LifeCycleTime",$param) and $param["LifeCycleTime"] !== null) {
            $this->LifeCycleTime = $param["LifeCycleTime"];
        }

        if (array_key_exists("IsPartitionTable",$param) and $param["IsPartitionTable"] !== null) {
            $this->IsPartitionTable = $param["IsPartitionTable"];
        }

        if (array_key_exists("PartitionColumns",$param) and $param["PartitionColumns"] !== null) {
            $this->PartitionColumns = $param["PartitionColumns"];
        }

        if (array_key_exists("DateFormat",$param) and $param["DateFormat"] !== null) {
            $this->DateFormat = $param["DateFormat"];
        }

        if (array_key_exists("PartitionExpireDays",$param) and $param["PartitionExpireDays"] !== null) {
            $this->PartitionExpireDays = $param["PartitionExpireDays"];
        }

        if (array_key_exists("TableProperties",$param) and $param["TableProperties"] !== null) {
            $this->TableProperties = [];
            foreach ($param["TableProperties"] as $key => $value){
                $obj = new TableMetaProperty();
                $obj->deserialize($value);
                array_push($this->TableProperties, $obj);
            }
        }

        if (array_key_exists("Environment",$param) and $param["Environment"] !== null) {
            $this->Environment = $param["Environment"];
        }

        if (array_key_exists("Schema",$param) and $param["Schema"] !== null) {
            $this->Schema = $param["Schema"];
        }

        if (array_key_exists("CollectDatasourceList",$param) and $param["CollectDatasourceList"] !== null) {
            $this->CollectDatasourceList = [];
            foreach ($param["CollectDatasourceList"] as $key => $value){
                $obj = new GovDatasourceInfo();
                $obj->deserialize($value);
                array_push($this->CollectDatasourceList, $obj);
            }
        }

        if (array_key_exists("CollectJobId",$param) and $param["CollectJobId"] !== null) {
            $this->CollectJobId = $param["CollectJobId"];
        }

        if (array_key_exists("CollectJobName",$param) and $param["CollectJobName"] !== null) {
            $this->CollectJobName = $param["CollectJobName"];
        }

        if (array_key_exists("Urn",$param) and $param["Urn"] !== null) {
            $this->Urn = $param["Urn"];
        }

        if (array_key_exists("HasBizPermission",$param) and $param["HasBizPermission"] !== null) {
            $this->HasBizPermission = $param["HasBizPermission"];
        }

        if (array_key_exists("OwnerByEngine",$param) and $param["OwnerByEngine"] !== null) {
            $this->OwnerByEngine = $param["OwnerByEngine"];
        }

        if (array_key_exists("ErrorTips",$param) and $param["ErrorTips"] !== null) {
            $this->ErrorTips = $param["ErrorTips"];
        }

        if (array_key_exists("IfSupportCreateAndDDL",$param) and $param["IfSupportCreateAndDDL"] !== null) {
            $this->IfSupportCreateAndDDL = new CreateAndDDLSupport();
            $this->IfSupportCreateAndDDL->deserialize($param["IfSupportCreateAndDDL"]);
        }

        if (array_key_exists("DataFromType",$param) and $param["DataFromType"] !== null) {
            $this->DataFromType = $param["DataFromType"];
        }

        if (array_key_exists("EngineOwner",$param) and $param["EngineOwner"] !== null) {
            $this->EngineOwner = $param["EngineOwner"];
        }

        if (array_key_exists("DataLayerUuid",$param) and $param["DataLayerUuid"] !== null) {
            $this->DataLayerUuid = $param["DataLayerUuid"];
        }

        if (array_key_exists("DataLayerName",$param) and $param["DataLayerName"] !== null) {
            $this->DataLayerName = $param["DataLayerName"];
        }

        if (array_key_exists("ColumnCount",$param) and $param["ColumnCount"] !== null) {
            $this->ColumnCount = $param["ColumnCount"];
        }

        if (array_key_exists("TablePermissionFlag",$param) and $param["TablePermissionFlag"] !== null) {
            $this->TablePermissionFlag = $param["TablePermissionFlag"];
        }

        if (array_key_exists("AssetStatus",$param) and $param["AssetStatus"] !== null) {
            $this->AssetStatus = $param["AssetStatus"];
        }

        if (array_key_exists("AssetLevel",$param) and $param["AssetLevel"] !== null) {
            $this->AssetLevel = $param["AssetLevel"];
        }

        if (array_key_exists("AssetCode",$param) and $param["AssetCode"] !== null) {
            $this->AssetCode = $param["AssetCode"];
        }

        if (array_key_exists("AssetAuditStatus",$param) and $param["AssetAuditStatus"] !== null) {
            $this->AssetAuditStatus = $param["AssetAuditStatus"];
        }

        if (array_key_exists("PublishedTime",$param) and $param["PublishedTime"] !== null) {
            $this->PublishedTime = $param["PublishedTime"];
        }

        if (array_key_exists("TagInfoList",$param) and $param["TagInfoList"] !== null) {
            $this->TagInfoList = [];
            foreach ($param["TagInfoList"] as $key => $value){
                $obj = new LabelTag();
                $obj->deserialize($value);
                array_push($this->TagInfoList, $obj);
            }
        }

        if (array_key_exists("LabelValueSelections",$param) and $param["LabelValueSelections"] !== null) {
            $this->LabelValueSelections = [];
            foreach ($param["LabelValueSelections"] as $key => $value){
                $obj = new LabelValueSelection();
                $obj->deserialize($value);
                array_push($this->LabelValueSelections, $obj);
            }
        }

        if (array_key_exists("Namespace",$param) and $param["Namespace"] !== null) {
            $this->Namespace = $param["Namespace"];
        }

        if (array_key_exists("MetaFrom",$param) and $param["MetaFrom"] !== null) {
            $this->MetaFrom = $param["MetaFrom"];
        }

        if (array_key_exists("EngineCreator",$param) and $param["EngineCreator"] !== null) {
            $this->EngineCreator = $param["EngineCreator"];
        }

        if (array_key_exists("ProjectStatus",$param) and $param["ProjectStatus"] !== null) {
            $this->ProjectStatus = $param["ProjectStatus"];
        }
    }
}
