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
namespace TencentCloud\Tse\V20201207\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreateEngine请求参数结构体
 *
 * @method string getEngineType() 获取<p>引擎类型。参考值：</p><ul><li>zookeeper</li><li>nacos</li><li>consul</li><li>apollo</li><li>eureka</li><li>polaris</li></ul>
 * @method void setEngineType(string $EngineType) 设置<p>引擎类型。参考值：</p><ul><li>zookeeper</li><li>nacos</li><li>consul</li><li>apollo</li><li>eureka</li><li>polaris</li></ul>
 * @method string getEngineVersion() 获取<p>引擎的开源版本。每种引擎支持的开源版本不同，请参考产品文档或者控制台购买页</p>
 * @method void setEngineVersion(string $EngineVersion) 设置<p>引擎的开源版本。每种引擎支持的开源版本不同，请参考产品文档或者控制台购买页</p>
 * @method string getEngineProductVersion() 获取<p>引擎的产品版本。参考值：</p><ul><li>STANDARD： 标准版</li><li>PROFESSIONAL: 专业版（Zookeeper）/企业版（PolarisMesh）</li></ul><p>引擎各版本及可选择的规格、节点数说明：<br>apollo - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：1，2，3，4，5</p><p>eureka - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：3，4，5</p><p>polarismesh - STANDARD版本<br>规格列表：NUM50、NUM100、NUM200、NUM500、NUM1000、NUM5000、NUM10000、NUM50000</p><p>兼容原spec-xxxxxx形式的规格ID</p>
 * @method void setEngineProductVersion(string $EngineProductVersion) 设置<p>引擎的产品版本。参考值：</p><ul><li>STANDARD： 标准版</li><li>PROFESSIONAL: 专业版（Zookeeper）/企业版（PolarisMesh）</li></ul><p>引擎各版本及可选择的规格、节点数说明：<br>apollo - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：1，2，3，4，5</p><p>eureka - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：3，4，5</p><p>polarismesh - STANDARD版本<br>规格列表：NUM50、NUM100、NUM200、NUM500、NUM1000、NUM5000、NUM10000、NUM50000</p><p>兼容原spec-xxxxxx形式的规格ID</p>
 * @method string getEngineRegion() 获取<p>引擎所在地域。参考值说明：<br>中国区 参考值：</p><ul><li>ap-guangzhou：广州</li><li>ap-beijing：北京</li><li>ap-chengdu：成都</li><li>ap-chongqing：重庆</li><li>ap-nanjing：南京</li><li>ap-shanghai：上海</li><li>ap-hongkong：香港</li><li>ap-taipei：台北<br>亚太区 参考值：</li><li>ap-jakarta：雅加达</li><li>ap-singapore：新加坡<br>北美区 参考值</li><li>na-siliconvalley：硅谷</li><li>na-ashburn: 弗吉尼亚<br>金融专区 参考值</li><li>ap-beijing-fsi：北京金融</li><li>ap-shanghai-fsi：上海金融</li><li>ap-shenzhen-fsi：深圳金融</li></ul>
 * @method void setEngineRegion(string $EngineRegion) 设置<p>引擎所在地域。参考值说明：<br>中国区 参考值：</p><ul><li>ap-guangzhou：广州</li><li>ap-beijing：北京</li><li>ap-chengdu：成都</li><li>ap-chongqing：重庆</li><li>ap-nanjing：南京</li><li>ap-shanghai：上海</li><li>ap-hongkong：香港</li><li>ap-taipei：台北<br>亚太区 参考值：</li><li>ap-jakarta：雅加达</li><li>ap-singapore：新加坡<br>北美区 参考值</li><li>na-siliconvalley：硅谷</li><li>na-ashburn: 弗吉尼亚<br>金融专区 参考值</li><li>ap-beijing-fsi：北京金融</li><li>ap-shanghai-fsi：上海金融</li><li>ap-shenzhen-fsi：深圳金融</li></ul>
 * @method string getEngineName() 获取<p>引擎名称。参考值：</p><ul><li>eurek-test</li></ul>
 * @method void setEngineName(string $EngineName) 设置<p>引擎名称。参考值：</p><ul><li>eurek-test</li></ul>
 * @method integer getTradeType() 获取<p>付费类型。参考值：</p><ul><li>0：后付费</li><li>1：预付费（接口暂不支持创建预付费实例）</li></ul>
 * @method void setTradeType(integer $TradeType) 设置<p>付费类型。参考值：</p><ul><li>0：后付费</li><li>1：预付费（接口暂不支持创建预付费实例）</li></ul>
 * @method string getEngineResourceSpec() 获取<p>引擎的节点规格 ID。参见EngineProductVersion字段说明<br>北极星支持的引擎规格ID与节点数对应关系：<br>基础版：<br>spec-c160bas1 500<br>spec-c160bas2 1000<br>spec-c160bas3 2000<br>spec-c160bas4 5000<br>spec-c160bas5 10000<br>spec-c160bas6 20000<br>spec-c160bas7 50000<br>企业版：<br>spec-c160pro50 50<br>spec-c160pro100 100<br>spec-c160pro200 200<br>spec-c160pro500 500<br>spec-c160pro1k 1000<br>spec-c160pro5k 5000<br>spec-c160pro10k 10000<br>spec-c160pro20k 20000<br>spec-c160pro50k 50000<br>开发版：<br>spec-c160dev1 50</p>
 * @method void setEngineResourceSpec(string $EngineResourceSpec) 设置<p>引擎的节点规格 ID。参见EngineProductVersion字段说明<br>北极星支持的引擎规格ID与节点数对应关系：<br>基础版：<br>spec-c160bas1 500<br>spec-c160bas2 1000<br>spec-c160bas3 2000<br>spec-c160bas4 5000<br>spec-c160bas5 10000<br>spec-c160bas6 20000<br>spec-c160bas7 50000<br>企业版：<br>spec-c160pro50 50<br>spec-c160pro100 100<br>spec-c160pro200 200<br>spec-c160pro500 500<br>spec-c160pro1k 1000<br>spec-c160pro5k 5000<br>spec-c160pro10k 10000<br>spec-c160pro20k 20000<br>spec-c160pro50k 50000<br>开发版：<br>spec-c160dev1 50</p>
 * @method integer getEngineNodeNum() 获取<p>引擎的节点数量。参见EngineProductVersion字段说明</p>
 * @method void setEngineNodeNum(integer $EngineNodeNum) 设置<p>引擎的节点数量。参见EngineProductVersion字段说明</p>
 * @method string getVpcId() 获取<p>VPC ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>vpc-conz6aix</li></ul>
 * @method void setVpcId(string $VpcId) 设置<p>VPC ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>vpc-conz6aix</li></ul>
 * @method string getSubnetId() 获取<p>子网 ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>subnet-ahde9me9</li></ul>
 * @method void setSubnetId(string $SubnetId) 设置<p>子网 ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>subnet-ahde9me9</li></ul>
 * @method array getApolloEnvParams() 获取<p>Apollo 环境配置参数列表。参数说明：<br>如果创建Apollo类型，此参数为必填的环境信息列表，最多可选4个环境。环境信息参数说明：</p><ul><li>Name：环境名。参考值：prod, dev, fat, uat</li><li>EngineResourceSpec：环境内引擎的节点规格ID。参见EngineProductVersion参数说明</li><li>EngineNodeNum：环境内引擎的节点数量。参见EngineProductVersion参数说明，其中prod环境支持的节点数为2，3，4，5</li><li>StorageCapacity：配置存储空间大小，以GB为单位，步长为5.参考值：35</li><li>VpcId：VPC ID。参考值：vpc-conz6aix</li><li>SubnetId：子网 ID。参考值：subnet-ahde9me9</li></ul>
 * @method void setApolloEnvParams(array $ApolloEnvParams) 设置<p>Apollo 环境配置参数列表。参数说明：<br>如果创建Apollo类型，此参数为必填的环境信息列表，最多可选4个环境。环境信息参数说明：</p><ul><li>Name：环境名。参考值：prod, dev, fat, uat</li><li>EngineResourceSpec：环境内引擎的节点规格ID。参见EngineProductVersion参数说明</li><li>EngineNodeNum：环境内引擎的节点数量。参见EngineProductVersion参数说明，其中prod环境支持的节点数为2，3，4，5</li><li>StorageCapacity：配置存储空间大小，以GB为单位，步长为5.参考值：35</li><li>VpcId：VPC ID。参考值：vpc-conz6aix</li><li>SubnetId：子网 ID。参考值：subnet-ahde9me9</li></ul>
 * @method array getEngineTags() 获取<p>引擎的标签列表。用户自定义的key/value形式，无参考值</p>
 * @method void setEngineTags(array $EngineTags) 设置<p>引擎的标签列表。用户自定义的key/value形式，无参考值</p>
 * @method EngineAdmin getEngineAdmin() 获取<p>引擎的初始账号信息。可设置参数：</p><ul><li>Name：控制台初始用户名</li><li>Password：控制台初始密码</li><li>Token：引擎接口的管理员 Token</li></ul>
 * @method void setEngineAdmin(EngineAdmin $EngineAdmin) 设置<p>引擎的初始账号信息。可设置参数：</p><ul><li>Name：控制台初始用户名</li><li>Password：控制台初始密码</li><li>Token：引擎接口的管理员 Token</li></ul>
 * @method integer getPrepaidPeriod() 获取<p>预付费时长，以月为单位</p>
 * @method void setPrepaidPeriod(integer $PrepaidPeriod) 设置<p>预付费时长，以月为单位</p>
 * @method integer getPrepaidRenewFlag() 获取<p>自动续费标记，仅预付费使用。参考值：</p><ul><li>0：不自动续费</li><li>1：自动续费</li></ul>
 * @method void setPrepaidRenewFlag(integer $PrepaidRenewFlag) 设置<p>自动续费标记，仅预付费使用。参考值：</p><ul><li>0：不自动续费</li><li>1：自动续费</li></ul>
 * @method array getEngineRegionInfos() 获取<p>跨地域部署的引擎地域配置详情<br>zk标准版没有跨地域部署，请不要填写<br>zk专业版跨地域部署开启了固定Leader所在地域，需要满足以下条件</p><ul><li>固定Leader所在地域当前仅支持跨两个地域</li><li>leader地域的副本数必须是3/2 + 1，5/2+1，7/2+1，也就是 2，3，4</li></ul>
 * @method void setEngineRegionInfos(array $EngineRegionInfos) 设置<p>跨地域部署的引擎地域配置详情<br>zk标准版没有跨地域部署，请不要填写<br>zk专业版跨地域部署开启了固定Leader所在地域，需要满足以下条件</p><ul><li>固定Leader所在地域当前仅支持跨两个地域</li><li>leader地域的副本数必须是3/2 + 1，5/2+1，7/2+1，也就是 2，3，4</li></ul>
 * @method string getStorageType() 获取<p>zk标准版请填CLOUD_PREMIUM，zk标准版无法选择磁盘类型和磁盘容量，默认为CLOUD_PREMIUM<br>zk专业版可以为：CLOUD_SSD,CLOUD_SSD_PLUS,CLOUD_PREMIUM</p>
 * @method void setStorageType(string $StorageType) 设置<p>zk标准版请填CLOUD_PREMIUM，zk标准版无法选择磁盘类型和磁盘容量，默认为CLOUD_PREMIUM<br>zk专业版可以为：CLOUD_SSD,CLOUD_SSD_PLUS,CLOUD_PREMIUM</p>
 * @method integer getStorageCapacity() 获取<p>zk标准版请填50，zk标准版无法选择磁盘类型和磁盘容量，磁盘容量默认为50</p>
 * @method void setStorageCapacity(integer $StorageCapacity) 设置<p>zk标准版请填50，zk标准版无法选择磁盘类型和磁盘容量，磁盘容量默认为50</p>
 * @method array getStorageOption() 获取<p>zk专业版至多有两个盘，且磁盘的容量在50-3200之间<br>如果只有一个磁盘，storageCapacity与storageOption里面的capacity应该一致</p>
 * @method void setStorageOption(array $StorageOption) 设置<p>zk专业版至多有两个盘，且磁盘的容量在50-3200之间<br>如果只有一个磁盘，storageCapacity与storageOption里面的capacity应该一致</p>
 * @method string getAffinityConstraint() 获取<p>ZK引擎实例，可用区分布约束，STRICT:强约束，PERMISSIVE: 弱约束</p>
 * @method void setAffinityConstraint(string $AffinityConstraint) 设置<p>ZK引擎实例，可用区分布约束，STRICT:强约束，PERMISSIVE: 弱约束</p>
 * @method array getZoneIds() 获取<p>指定zone id列表</p>
 * @method void setZoneIds(array $ZoneIds) 设置<p>指定zone id列表</p>
 * @method string getEngineRegionTag() 获取<p>地域特殊标签，用于区分相同地域，不通的业务属性</p>
 * @method void setEngineRegionTag(string $EngineRegionTag) 设置<p>地域特殊标签，用于区分相同地域，不通的业务属性</p>
 * @method array getZooKeeperConfigInfoList() 获取<p>Zookeeper 环境配置参数列表</p>
 * @method void setZooKeeperConfigInfoList(array $ZooKeeperConfigInfoList) 设置<p>Zookeeper 环境配置参数列表</p>
 */
class CreateEngineRequest extends AbstractModel
{
    /**
     * @var string <p>引擎类型。参考值：</p><ul><li>zookeeper</li><li>nacos</li><li>consul</li><li>apollo</li><li>eureka</li><li>polaris</li></ul>
     */
    public $EngineType;

    /**
     * @var string <p>引擎的开源版本。每种引擎支持的开源版本不同，请参考产品文档或者控制台购买页</p>
     */
    public $EngineVersion;

    /**
     * @var string <p>引擎的产品版本。参考值：</p><ul><li>STANDARD： 标准版</li><li>PROFESSIONAL: 专业版（Zookeeper）/企业版（PolarisMesh）</li></ul><p>引擎各版本及可选择的规格、节点数说明：<br>apollo - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：1，2，3，4，5</p><p>eureka - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：3，4，5</p><p>polarismesh - STANDARD版本<br>规格列表：NUM50、NUM100、NUM200、NUM500、NUM1000、NUM5000、NUM10000、NUM50000</p><p>兼容原spec-xxxxxx形式的规格ID</p>
     */
    public $EngineProductVersion;

    /**
     * @var string <p>引擎所在地域。参考值说明：<br>中国区 参考值：</p><ul><li>ap-guangzhou：广州</li><li>ap-beijing：北京</li><li>ap-chengdu：成都</li><li>ap-chongqing：重庆</li><li>ap-nanjing：南京</li><li>ap-shanghai：上海</li><li>ap-hongkong：香港</li><li>ap-taipei：台北<br>亚太区 参考值：</li><li>ap-jakarta：雅加达</li><li>ap-singapore：新加坡<br>北美区 参考值</li><li>na-siliconvalley：硅谷</li><li>na-ashburn: 弗吉尼亚<br>金融专区 参考值</li><li>ap-beijing-fsi：北京金融</li><li>ap-shanghai-fsi：上海金融</li><li>ap-shenzhen-fsi：深圳金融</li></ul>
     */
    public $EngineRegion;

    /**
     * @var string <p>引擎名称。参考值：</p><ul><li>eurek-test</li></ul>
     */
    public $EngineName;

    /**
     * @var integer <p>付费类型。参考值：</p><ul><li>0：后付费</li><li>1：预付费（接口暂不支持创建预付费实例）</li></ul>
     */
    public $TradeType;

    /**
     * @var string <p>引擎的节点规格 ID。参见EngineProductVersion字段说明<br>北极星支持的引擎规格ID与节点数对应关系：<br>基础版：<br>spec-c160bas1 500<br>spec-c160bas2 1000<br>spec-c160bas3 2000<br>spec-c160bas4 5000<br>spec-c160bas5 10000<br>spec-c160bas6 20000<br>spec-c160bas7 50000<br>企业版：<br>spec-c160pro50 50<br>spec-c160pro100 100<br>spec-c160pro200 200<br>spec-c160pro500 500<br>spec-c160pro1k 1000<br>spec-c160pro5k 5000<br>spec-c160pro10k 10000<br>spec-c160pro20k 20000<br>spec-c160pro50k 50000<br>开发版：<br>spec-c160dev1 50</p>
     */
    public $EngineResourceSpec;

    /**
     * @var integer <p>引擎的节点数量。参见EngineProductVersion字段说明</p>
     */
    public $EngineNodeNum;

    /**
     * @var string <p>VPC ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>vpc-conz6aix</li></ul>
     */
    public $VpcId;

    /**
     * @var string <p>子网 ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>subnet-ahde9me9</li></ul>
     */
    public $SubnetId;

    /**
     * @var array <p>Apollo 环境配置参数列表。参数说明：<br>如果创建Apollo类型，此参数为必填的环境信息列表，最多可选4个环境。环境信息参数说明：</p><ul><li>Name：环境名。参考值：prod, dev, fat, uat</li><li>EngineResourceSpec：环境内引擎的节点规格ID。参见EngineProductVersion参数说明</li><li>EngineNodeNum：环境内引擎的节点数量。参见EngineProductVersion参数说明，其中prod环境支持的节点数为2，3，4，5</li><li>StorageCapacity：配置存储空间大小，以GB为单位，步长为5.参考值：35</li><li>VpcId：VPC ID。参考值：vpc-conz6aix</li><li>SubnetId：子网 ID。参考值：subnet-ahde9me9</li></ul>
     */
    public $ApolloEnvParams;

    /**
     * @var array <p>引擎的标签列表。用户自定义的key/value形式，无参考值</p>
     */
    public $EngineTags;

    /**
     * @var EngineAdmin <p>引擎的初始账号信息。可设置参数：</p><ul><li>Name：控制台初始用户名</li><li>Password：控制台初始密码</li><li>Token：引擎接口的管理员 Token</li></ul>
     */
    public $EngineAdmin;

    /**
     * @var integer <p>预付费时长，以月为单位</p>
     */
    public $PrepaidPeriod;

    /**
     * @var integer <p>自动续费标记，仅预付费使用。参考值：</p><ul><li>0：不自动续费</li><li>1：自动续费</li></ul>
     */
    public $PrepaidRenewFlag;

    /**
     * @var array <p>跨地域部署的引擎地域配置详情<br>zk标准版没有跨地域部署，请不要填写<br>zk专业版跨地域部署开启了固定Leader所在地域，需要满足以下条件</p><ul><li>固定Leader所在地域当前仅支持跨两个地域</li><li>leader地域的副本数必须是3/2 + 1，5/2+1，7/2+1，也就是 2，3，4</li></ul>
     */
    public $EngineRegionInfos;

    /**
     * @var string <p>zk标准版请填CLOUD_PREMIUM，zk标准版无法选择磁盘类型和磁盘容量，默认为CLOUD_PREMIUM<br>zk专业版可以为：CLOUD_SSD,CLOUD_SSD_PLUS,CLOUD_PREMIUM</p>
     */
    public $StorageType;

    /**
     * @var integer <p>zk标准版请填50，zk标准版无法选择磁盘类型和磁盘容量，磁盘容量默认为50</p>
     */
    public $StorageCapacity;

    /**
     * @var array <p>zk专业版至多有两个盘，且磁盘的容量在50-3200之间<br>如果只有一个磁盘，storageCapacity与storageOption里面的capacity应该一致</p>
     */
    public $StorageOption;

    /**
     * @var string <p>ZK引擎实例，可用区分布约束，STRICT:强约束，PERMISSIVE: 弱约束</p>
     */
    public $AffinityConstraint;

    /**
     * @var array <p>指定zone id列表</p>
     */
    public $ZoneIds;

    /**
     * @var string <p>地域特殊标签，用于区分相同地域，不通的业务属性</p>
     */
    public $EngineRegionTag;

    /**
     * @var array <p>Zookeeper 环境配置参数列表</p>
     */
    public $ZooKeeperConfigInfoList;

    /**
     * @param string $EngineType <p>引擎类型。参考值：</p><ul><li>zookeeper</li><li>nacos</li><li>consul</li><li>apollo</li><li>eureka</li><li>polaris</li></ul>
     * @param string $EngineVersion <p>引擎的开源版本。每种引擎支持的开源版本不同，请参考产品文档或者控制台购买页</p>
     * @param string $EngineProductVersion <p>引擎的产品版本。参考值：</p><ul><li>STANDARD： 标准版</li><li>PROFESSIONAL: 专业版（Zookeeper）/企业版（PolarisMesh）</li></ul><p>引擎各版本及可选择的规格、节点数说明：<br>apollo - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：1，2，3，4，5</p><p>eureka - STANDARD版本<br>规格列表：1C2G、2C4G、4C8G、8C16G、16C32G<br>节点数：3，4，5</p><p>polarismesh - STANDARD版本<br>规格列表：NUM50、NUM100、NUM200、NUM500、NUM1000、NUM5000、NUM10000、NUM50000</p><p>兼容原spec-xxxxxx形式的规格ID</p>
     * @param string $EngineRegion <p>引擎所在地域。参考值说明：<br>中国区 参考值：</p><ul><li>ap-guangzhou：广州</li><li>ap-beijing：北京</li><li>ap-chengdu：成都</li><li>ap-chongqing：重庆</li><li>ap-nanjing：南京</li><li>ap-shanghai：上海</li><li>ap-hongkong：香港</li><li>ap-taipei：台北<br>亚太区 参考值：</li><li>ap-jakarta：雅加达</li><li>ap-singapore：新加坡<br>北美区 参考值</li><li>na-siliconvalley：硅谷</li><li>na-ashburn: 弗吉尼亚<br>金融专区 参考值</li><li>ap-beijing-fsi：北京金融</li><li>ap-shanghai-fsi：上海金融</li><li>ap-shenzhen-fsi：深圳金融</li></ul>
     * @param string $EngineName <p>引擎名称。参考值：</p><ul><li>eurek-test</li></ul>
     * @param integer $TradeType <p>付费类型。参考值：</p><ul><li>0：后付费</li><li>1：预付费（接口暂不支持创建预付费实例）</li></ul>
     * @param string $EngineResourceSpec <p>引擎的节点规格 ID。参见EngineProductVersion字段说明<br>北极星支持的引擎规格ID与节点数对应关系：<br>基础版：<br>spec-c160bas1 500<br>spec-c160bas2 1000<br>spec-c160bas3 2000<br>spec-c160bas4 5000<br>spec-c160bas5 10000<br>spec-c160bas6 20000<br>spec-c160bas7 50000<br>企业版：<br>spec-c160pro50 50<br>spec-c160pro100 100<br>spec-c160pro200 200<br>spec-c160pro500 500<br>spec-c160pro1k 1000<br>spec-c160pro5k 5000<br>spec-c160pro10k 10000<br>spec-c160pro20k 20000<br>spec-c160pro50k 50000<br>开发版：<br>spec-c160dev1 50</p>
     * @param integer $EngineNodeNum <p>引擎的节点数量。参见EngineProductVersion字段说明</p>
     * @param string $VpcId <p>VPC ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>vpc-conz6aix</li></ul>
     * @param string $SubnetId <p>子网 ID。在 VPC 的子网内分配一个 IP 作为引擎的访问地址。参考值：</p><ul><li>subnet-ahde9me9</li></ul>
     * @param array $ApolloEnvParams <p>Apollo 环境配置参数列表。参数说明：<br>如果创建Apollo类型，此参数为必填的环境信息列表，最多可选4个环境。环境信息参数说明：</p><ul><li>Name：环境名。参考值：prod, dev, fat, uat</li><li>EngineResourceSpec：环境内引擎的节点规格ID。参见EngineProductVersion参数说明</li><li>EngineNodeNum：环境内引擎的节点数量。参见EngineProductVersion参数说明，其中prod环境支持的节点数为2，3，4，5</li><li>StorageCapacity：配置存储空间大小，以GB为单位，步长为5.参考值：35</li><li>VpcId：VPC ID。参考值：vpc-conz6aix</li><li>SubnetId：子网 ID。参考值：subnet-ahde9me9</li></ul>
     * @param array $EngineTags <p>引擎的标签列表。用户自定义的key/value形式，无参考值</p>
     * @param EngineAdmin $EngineAdmin <p>引擎的初始账号信息。可设置参数：</p><ul><li>Name：控制台初始用户名</li><li>Password：控制台初始密码</li><li>Token：引擎接口的管理员 Token</li></ul>
     * @param integer $PrepaidPeriod <p>预付费时长，以月为单位</p>
     * @param integer $PrepaidRenewFlag <p>自动续费标记，仅预付费使用。参考值：</p><ul><li>0：不自动续费</li><li>1：自动续费</li></ul>
     * @param array $EngineRegionInfos <p>跨地域部署的引擎地域配置详情<br>zk标准版没有跨地域部署，请不要填写<br>zk专业版跨地域部署开启了固定Leader所在地域，需要满足以下条件</p><ul><li>固定Leader所在地域当前仅支持跨两个地域</li><li>leader地域的副本数必须是3/2 + 1，5/2+1，7/2+1，也就是 2，3，4</li></ul>
     * @param string $StorageType <p>zk标准版请填CLOUD_PREMIUM，zk标准版无法选择磁盘类型和磁盘容量，默认为CLOUD_PREMIUM<br>zk专业版可以为：CLOUD_SSD,CLOUD_SSD_PLUS,CLOUD_PREMIUM</p>
     * @param integer $StorageCapacity <p>zk标准版请填50，zk标准版无法选择磁盘类型和磁盘容量，磁盘容量默认为50</p>
     * @param array $StorageOption <p>zk专业版至多有两个盘，且磁盘的容量在50-3200之间<br>如果只有一个磁盘，storageCapacity与storageOption里面的capacity应该一致</p>
     * @param string $AffinityConstraint <p>ZK引擎实例，可用区分布约束，STRICT:强约束，PERMISSIVE: 弱约束</p>
     * @param array $ZoneIds <p>指定zone id列表</p>
     * @param string $EngineRegionTag <p>地域特殊标签，用于区分相同地域，不通的业务属性</p>
     * @param array $ZooKeeperConfigInfoList <p>Zookeeper 环境配置参数列表</p>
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
        if (array_key_exists("EngineType",$param) and $param["EngineType"] !== null) {
            $this->EngineType = $param["EngineType"];
        }

        if (array_key_exists("EngineVersion",$param) and $param["EngineVersion"] !== null) {
            $this->EngineVersion = $param["EngineVersion"];
        }

        if (array_key_exists("EngineProductVersion",$param) and $param["EngineProductVersion"] !== null) {
            $this->EngineProductVersion = $param["EngineProductVersion"];
        }

        if (array_key_exists("EngineRegion",$param) and $param["EngineRegion"] !== null) {
            $this->EngineRegion = $param["EngineRegion"];
        }

        if (array_key_exists("EngineName",$param) and $param["EngineName"] !== null) {
            $this->EngineName = $param["EngineName"];
        }

        if (array_key_exists("TradeType",$param) and $param["TradeType"] !== null) {
            $this->TradeType = $param["TradeType"];
        }

        if (array_key_exists("EngineResourceSpec",$param) and $param["EngineResourceSpec"] !== null) {
            $this->EngineResourceSpec = $param["EngineResourceSpec"];
        }

        if (array_key_exists("EngineNodeNum",$param) and $param["EngineNodeNum"] !== null) {
            $this->EngineNodeNum = $param["EngineNodeNum"];
        }

        if (array_key_exists("VpcId",$param) and $param["VpcId"] !== null) {
            $this->VpcId = $param["VpcId"];
        }

        if (array_key_exists("SubnetId",$param) and $param["SubnetId"] !== null) {
            $this->SubnetId = $param["SubnetId"];
        }

        if (array_key_exists("ApolloEnvParams",$param) and $param["ApolloEnvParams"] !== null) {
            $this->ApolloEnvParams = [];
            foreach ($param["ApolloEnvParams"] as $key => $value){
                $obj = new ApolloEnvParam();
                $obj->deserialize($value);
                array_push($this->ApolloEnvParams, $obj);
            }
        }

        if (array_key_exists("EngineTags",$param) and $param["EngineTags"] !== null) {
            $this->EngineTags = [];
            foreach ($param["EngineTags"] as $key => $value){
                $obj = new InstanceTagInfo();
                $obj->deserialize($value);
                array_push($this->EngineTags, $obj);
            }
        }

        if (array_key_exists("EngineAdmin",$param) and $param["EngineAdmin"] !== null) {
            $this->EngineAdmin = new EngineAdmin();
            $this->EngineAdmin->deserialize($param["EngineAdmin"]);
        }

        if (array_key_exists("PrepaidPeriod",$param) and $param["PrepaidPeriod"] !== null) {
            $this->PrepaidPeriod = $param["PrepaidPeriod"];
        }

        if (array_key_exists("PrepaidRenewFlag",$param) and $param["PrepaidRenewFlag"] !== null) {
            $this->PrepaidRenewFlag = $param["PrepaidRenewFlag"];
        }

        if (array_key_exists("EngineRegionInfos",$param) and $param["EngineRegionInfos"] !== null) {
            $this->EngineRegionInfos = [];
            foreach ($param["EngineRegionInfos"] as $key => $value){
                $obj = new EngineRegionInfo();
                $obj->deserialize($value);
                array_push($this->EngineRegionInfos, $obj);
            }
        }

        if (array_key_exists("StorageType",$param) and $param["StorageType"] !== null) {
            $this->StorageType = $param["StorageType"];
        }

        if (array_key_exists("StorageCapacity",$param) and $param["StorageCapacity"] !== null) {
            $this->StorageCapacity = $param["StorageCapacity"];
        }

        if (array_key_exists("StorageOption",$param) and $param["StorageOption"] !== null) {
            $this->StorageOption = [];
            foreach ($param["StorageOption"] as $key => $value){
                $obj = new StorageOption();
                $obj->deserialize($value);
                array_push($this->StorageOption, $obj);
            }
        }

        if (array_key_exists("AffinityConstraint",$param) and $param["AffinityConstraint"] !== null) {
            $this->AffinityConstraint = $param["AffinityConstraint"];
        }

        if (array_key_exists("ZoneIds",$param) and $param["ZoneIds"] !== null) {
            $this->ZoneIds = $param["ZoneIds"];
        }

        if (array_key_exists("EngineRegionTag",$param) and $param["EngineRegionTag"] !== null) {
            $this->EngineRegionTag = $param["EngineRegionTag"];
        }

        if (array_key_exists("ZooKeeperConfigInfoList",$param) and $param["ZooKeeperConfigInfoList"] !== null) {
            $this->ZooKeeperConfigInfoList = [];
            foreach ($param["ZooKeeperConfigInfoList"] as $key => $value){
                $obj = new ZooKeeperConfigInfo();
                $obj->deserialize($value);
                array_push($this->ZooKeeperConfigInfoList, $obj);
            }
        }
    }
}
