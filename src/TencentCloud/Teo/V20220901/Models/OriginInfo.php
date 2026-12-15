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
namespace TencentCloud\Teo\V20220901\Models;
use TencentCloud\Common\AbstractModel;

/**
 * 加速域名源站信息。
 *
 * @method string getOriginType() 获取<p>源站类型，取值有：</p><li>IP_DOMAIN：IPV4、IPV6 或域名类型源站；</li><li>COS：腾讯云 COS 对象存储源站；</li><li>AWS_S3：AWS S3 对象存储源站；</li><li>ORIGIN_GROUP：源站组类型源站；</li><li>VOD：云点播；</li><li>SPACE：源站卸载，当前仅白名单开放；</li><li>LB：负载均衡，当前仅白名单开放。</li>
 * @method void setOriginType(string $OriginType) 设置<p>源站类型，取值有：</p><li>IP_DOMAIN：IPV4、IPV6 或域名类型源站；</li><li>COS：腾讯云 COS 对象存储源站；</li><li>AWS_S3：AWS S3 对象存储源站；</li><li>ORIGIN_GROUP：源站组类型源站；</li><li>VOD：云点播；</li><li>SPACE：源站卸载，当前仅白名单开放；</li><li>LB：负载均衡，当前仅白名单开放。</li>
 * @method string getOrigin() 获取<p>源站地址，根据 OriginType 的取值分为以下情况：</p><li>当 OriginType = IP_DOMAIN 时，该参数为 IPv4、IPv6 地址或域名；</li><li>当 OriginType = COS 时，该参数为 COS 桶的访问域名；</li><li>当 OriginType = AWS_S3，该参数为 S3 桶的访问域名；</li><li>当 OriginType = ORIGIN_GROUP 时，该参数为源站组 ID；支持跨站点引用其他站点的源站组 ID</li><li>当 OriginType = VOD 时，该参数为云点播应用 ID；</li><li>当 OriginType = LB 时，该参数为负载均衡实例 ID，该功能当前仅白名单开放；支持跨站点引用其他站点的负载均衡实例 ID；</li><li>当 OriginType = SPACE 时，该参数为源站卸载空间 ID，该功能当前仅白名单开放。</li>
 * @method void setOrigin(string $Origin) 设置<p>源站地址，根据 OriginType 的取值分为以下情况：</p><li>当 OriginType = IP_DOMAIN 时，该参数为 IPv4、IPv6 地址或域名；</li><li>当 OriginType = COS 时，该参数为 COS 桶的访问域名；</li><li>当 OriginType = AWS_S3，该参数为 S3 桶的访问域名；</li><li>当 OriginType = ORIGIN_GROUP 时，该参数为源站组 ID；支持跨站点引用其他站点的源站组 ID</li><li>当 OriginType = VOD 时，该参数为云点播应用 ID；</li><li>当 OriginType = LB 时，该参数为负载均衡实例 ID，该功能当前仅白名单开放；支持跨站点引用其他站点的负载均衡实例 ID；</li><li>当 OriginType = SPACE 时，该参数为源站卸载空间 ID，该功能当前仅白名单开放。</li>
 * @method string getBackupOrigin() 获取<p>备用源站组 ID，该参数仅在 OriginType = ORIGIN_GROUP 时生效，该字段为旧版能力，调用后控制台无法进行配置修改，如需使用请提交工单咨询。</p>
 * @method void setBackupOrigin(string $BackupOrigin) 设置<p>备用源站组 ID，该参数仅在 OriginType = ORIGIN_GROUP 时生效，该字段为旧版能力，调用后控制台无法进行配置修改，如需使用请提交工单咨询。</p>
 * @method string getPrivateAccess() 获取<p>指定是否允许访问私有对象存储源站，该参数仅当源站类型 OriginType = COS 或 AWS_S3 时会生效，取值有：</p><li>on：使用私有鉴权；</li><li>off：不使用私有鉴权。</li>不填写时，默认值为off。
 * @method void setPrivateAccess(string $PrivateAccess) 设置<p>指定是否允许访问私有对象存储源站，该参数仅当源站类型 OriginType = COS 或 AWS_S3 时会生效，取值有：</p><li>on：使用私有鉴权；</li><li>off：不使用私有鉴权。</li>不填写时，默认值为off。
 * @method array getPrivateParameters() 获取<p>私有鉴权使用参数，该参数仅当源站类型 PrivateAccess = on 时会生效。</p>
 * @method void setPrivateParameters(array $PrivateParameters) 设置<p>私有鉴权使用参数，该参数仅当源站类型 PrivateAccess = on 时会生效。</p>
 * @method string getHostHeader() 获取<p>自定义回源 HOST 头，该参数仅当 OriginType = IP_DOMAIN 时生效。当 OriginType 是其它类型源站时，不需要传入该参数，否则会报错。<br>当 OriginType = COS 或 AWS_S3 时，回源 HOST 头将与源站域名保持一致。<br>当 OriginType = ORIGIN_GROUP 时，回源 HOST 头遵循源站组内配置，如果没有配置则默认为加速域名。<br>当 OriginType = VOD 或 SPACE 时，无需配置该头部，按对应的回源域名生效。</p>
 * @method void setHostHeader(string $HostHeader) 设置<p>自定义回源 HOST 头，该参数仅当 OriginType = IP_DOMAIN 时生效。当 OriginType 是其它类型源站时，不需要传入该参数，否则会报错。<br>当 OriginType = COS 或 AWS_S3 时，回源 HOST 头将与源站域名保持一致。<br>当 OriginType = ORIGIN_GROUP 时，回源 HOST 头遵循源站组内配置，如果没有配置则默认为加速域名。<br>当 OriginType = VOD 或 SPACE 时，无需配置该头部，按对应的回源域名生效。</p>
 * @method integer getVodeoSubAppId() 获取<p>VODEO 子应用 ID。该参数当 OriginType = VODEO 时必填。</p>
 * @method void setVodeoSubAppId(integer $VodeoSubAppId) 设置<p>VODEO 子应用 ID。该参数当 OriginType = VODEO 时必填。</p>
 * @method string getVodeoDistributionRange() 获取<p>VODEO 分发范围，该参数当 OriginType = VODEO 时必填。取值有： </p><li>All：当前应用下所有存储桶；</li> <li>Bucket：指定的某一个存储桶。</li>
 * @method void setVodeoDistributionRange(string $VodeoDistributionRange) 设置<p>VODEO 分发范围，该参数当 OriginType = VODEO 时必填。取值有： </p><li>All：当前应用下所有存储桶；</li> <li>Bucket：指定的某一个存储桶。</li>
 * @method string getVodeoBucketId() 获取<p>VODEO 存储桶 ID，该参数当 OriginType = VODEO 且 VodeoDistributionRange = Bucket 时必填。</p>
 * @method void setVodeoBucketId(string $VodeoBucketId) 设置<p>VODEO 存储桶 ID，该参数当 OriginType = VODEO 且 VodeoDistributionRange = Bucket 时必填。</p>
 * @method string getVodOriginScope() 获取<p>云点播回源范围，该参数当 OriginType = VOD 时生效。取值有：<li>all：当前源站对应的云点播应用内所有文件；</li><li>bucket：当前源站对应的云点播应用下指定某一个存储桶内的文件，通过参数 VodBucketId 来指定存储桶。</li>不填写时，默认值为 all。</p>
 * @method void setVodOriginScope(string $VodOriginScope) 设置<p>云点播回源范围，该参数当 OriginType = VOD 时生效。取值有：<li>all：当前源站对应的云点播应用内所有文件；</li><li>bucket：当前源站对应的云点播应用下指定某一个存储桶内的文件，通过参数 VodBucketId 来指定存储桶。</li>不填写时，默认值为 all。</p>
 * @method string getVodBucketId() 获取<p>VOD 存储桶 ID，该参数当 OriginType = VOD 且 VodOriginScope = bucket 时必填。数据来源：云点播专业版应用下存储桶的存储 ID 。</p>
 * @method void setVodBucketId(string $VodBucketId) 设置<p>VOD 存储桶 ID，该参数当 OriginType = VOD 且 VodOriginScope = bucket 时必填。数据来源：云点播专业版应用下存储桶的存储 ID 。</p>
 */
class OriginInfo extends AbstractModel
{
    /**
     * @var string <p>源站类型，取值有：</p><li>IP_DOMAIN：IPV4、IPV6 或域名类型源站；</li><li>COS：腾讯云 COS 对象存储源站；</li><li>AWS_S3：AWS S3 对象存储源站；</li><li>ORIGIN_GROUP：源站组类型源站；</li><li>VOD：云点播；</li><li>SPACE：源站卸载，当前仅白名单开放；</li><li>LB：负载均衡，当前仅白名单开放。</li>
     */
    public $OriginType;

    /**
     * @var string <p>源站地址，根据 OriginType 的取值分为以下情况：</p><li>当 OriginType = IP_DOMAIN 时，该参数为 IPv4、IPv6 地址或域名；</li><li>当 OriginType = COS 时，该参数为 COS 桶的访问域名；</li><li>当 OriginType = AWS_S3，该参数为 S3 桶的访问域名；</li><li>当 OriginType = ORIGIN_GROUP 时，该参数为源站组 ID；支持跨站点引用其他站点的源站组 ID</li><li>当 OriginType = VOD 时，该参数为云点播应用 ID；</li><li>当 OriginType = LB 时，该参数为负载均衡实例 ID，该功能当前仅白名单开放；支持跨站点引用其他站点的负载均衡实例 ID；</li><li>当 OriginType = SPACE 时，该参数为源站卸载空间 ID，该功能当前仅白名单开放。</li>
     */
    public $Origin;

    /**
     * @var string <p>备用源站组 ID，该参数仅在 OriginType = ORIGIN_GROUP 时生效，该字段为旧版能力，调用后控制台无法进行配置修改，如需使用请提交工单咨询。</p>
     */
    public $BackupOrigin;

    /**
     * @var string <p>指定是否允许访问私有对象存储源站，该参数仅当源站类型 OriginType = COS 或 AWS_S3 时会生效，取值有：</p><li>on：使用私有鉴权；</li><li>off：不使用私有鉴权。</li>不填写时，默认值为off。
     */
    public $PrivateAccess;

    /**
     * @var array <p>私有鉴权使用参数，该参数仅当源站类型 PrivateAccess = on 时会生效。</p>
     */
    public $PrivateParameters;

    /**
     * @var string <p>自定义回源 HOST 头，该参数仅当 OriginType = IP_DOMAIN 时生效。当 OriginType 是其它类型源站时，不需要传入该参数，否则会报错。<br>当 OriginType = COS 或 AWS_S3 时，回源 HOST 头将与源站域名保持一致。<br>当 OriginType = ORIGIN_GROUP 时，回源 HOST 头遵循源站组内配置，如果没有配置则默认为加速域名。<br>当 OriginType = VOD 或 SPACE 时，无需配置该头部，按对应的回源域名生效。</p>
     */
    public $HostHeader;

    /**
     * @var integer <p>VODEO 子应用 ID。该参数当 OriginType = VODEO 时必填。</p>
     * @deprecated
     */
    public $VodeoSubAppId;

    /**
     * @var string <p>VODEO 分发范围，该参数当 OriginType = VODEO 时必填。取值有： </p><li>All：当前应用下所有存储桶；</li> <li>Bucket：指定的某一个存储桶。</li>
     * @deprecated
     */
    public $VodeoDistributionRange;

    /**
     * @var string <p>VODEO 存储桶 ID，该参数当 OriginType = VODEO 且 VodeoDistributionRange = Bucket 时必填。</p>
     * @deprecated
     */
    public $VodeoBucketId;

    /**
     * @var string <p>云点播回源范围，该参数当 OriginType = VOD 时生效。取值有：<li>all：当前源站对应的云点播应用内所有文件；</li><li>bucket：当前源站对应的云点播应用下指定某一个存储桶内的文件，通过参数 VodBucketId 来指定存储桶。</li>不填写时，默认值为 all。</p>
     */
    public $VodOriginScope;

    /**
     * @var string <p>VOD 存储桶 ID，该参数当 OriginType = VOD 且 VodOriginScope = bucket 时必填。数据来源：云点播专业版应用下存储桶的存储 ID 。</p>
     */
    public $VodBucketId;

    /**
     * @param string $OriginType <p>源站类型，取值有：</p><li>IP_DOMAIN：IPV4、IPV6 或域名类型源站；</li><li>COS：腾讯云 COS 对象存储源站；</li><li>AWS_S3：AWS S3 对象存储源站；</li><li>ORIGIN_GROUP：源站组类型源站；</li><li>VOD：云点播；</li><li>SPACE：源站卸载，当前仅白名单开放；</li><li>LB：负载均衡，当前仅白名单开放。</li>
     * @param string $Origin <p>源站地址，根据 OriginType 的取值分为以下情况：</p><li>当 OriginType = IP_DOMAIN 时，该参数为 IPv4、IPv6 地址或域名；</li><li>当 OriginType = COS 时，该参数为 COS 桶的访问域名；</li><li>当 OriginType = AWS_S3，该参数为 S3 桶的访问域名；</li><li>当 OriginType = ORIGIN_GROUP 时，该参数为源站组 ID；支持跨站点引用其他站点的源站组 ID</li><li>当 OriginType = VOD 时，该参数为云点播应用 ID；</li><li>当 OriginType = LB 时，该参数为负载均衡实例 ID，该功能当前仅白名单开放；支持跨站点引用其他站点的负载均衡实例 ID；</li><li>当 OriginType = SPACE 时，该参数为源站卸载空间 ID，该功能当前仅白名单开放。</li>
     * @param string $BackupOrigin <p>备用源站组 ID，该参数仅在 OriginType = ORIGIN_GROUP 时生效，该字段为旧版能力，调用后控制台无法进行配置修改，如需使用请提交工单咨询。</p>
     * @param string $PrivateAccess <p>指定是否允许访问私有对象存储源站，该参数仅当源站类型 OriginType = COS 或 AWS_S3 时会生效，取值有：</p><li>on：使用私有鉴权；</li><li>off：不使用私有鉴权。</li>不填写时，默认值为off。
     * @param array $PrivateParameters <p>私有鉴权使用参数，该参数仅当源站类型 PrivateAccess = on 时会生效。</p>
     * @param string $HostHeader <p>自定义回源 HOST 头，该参数仅当 OriginType = IP_DOMAIN 时生效。当 OriginType 是其它类型源站时，不需要传入该参数，否则会报错。<br>当 OriginType = COS 或 AWS_S3 时，回源 HOST 头将与源站域名保持一致。<br>当 OriginType = ORIGIN_GROUP 时，回源 HOST 头遵循源站组内配置，如果没有配置则默认为加速域名。<br>当 OriginType = VOD 或 SPACE 时，无需配置该头部，按对应的回源域名生效。</p>
     * @param integer $VodeoSubAppId <p>VODEO 子应用 ID。该参数当 OriginType = VODEO 时必填。</p>
     * @param string $VodeoDistributionRange <p>VODEO 分发范围，该参数当 OriginType = VODEO 时必填。取值有： </p><li>All：当前应用下所有存储桶；</li> <li>Bucket：指定的某一个存储桶。</li>
     * @param string $VodeoBucketId <p>VODEO 存储桶 ID，该参数当 OriginType = VODEO 且 VodeoDistributionRange = Bucket 时必填。</p>
     * @param string $VodOriginScope <p>云点播回源范围，该参数当 OriginType = VOD 时生效。取值有：<li>all：当前源站对应的云点播应用内所有文件；</li><li>bucket：当前源站对应的云点播应用下指定某一个存储桶内的文件，通过参数 VodBucketId 来指定存储桶。</li>不填写时，默认值为 all。</p>
     * @param string $VodBucketId <p>VOD 存储桶 ID，该参数当 OriginType = VOD 且 VodOriginScope = bucket 时必填。数据来源：云点播专业版应用下存储桶的存储 ID 。</p>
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
        if (array_key_exists("OriginType",$param) and $param["OriginType"] !== null) {
            $this->OriginType = $param["OriginType"];
        }

        if (array_key_exists("Origin",$param) and $param["Origin"] !== null) {
            $this->Origin = $param["Origin"];
        }

        if (array_key_exists("BackupOrigin",$param) and $param["BackupOrigin"] !== null) {
            $this->BackupOrigin = $param["BackupOrigin"];
        }

        if (array_key_exists("PrivateAccess",$param) and $param["PrivateAccess"] !== null) {
            $this->PrivateAccess = $param["PrivateAccess"];
        }

        if (array_key_exists("PrivateParameters",$param) and $param["PrivateParameters"] !== null) {
            $this->PrivateParameters = [];
            foreach ($param["PrivateParameters"] as $key => $value){
                $obj = new PrivateParameter();
                $obj->deserialize($value);
                array_push($this->PrivateParameters, $obj);
            }
        }

        if (array_key_exists("HostHeader",$param) and $param["HostHeader"] !== null) {
            $this->HostHeader = $param["HostHeader"];
        }

        if (array_key_exists("VodeoSubAppId",$param) and $param["VodeoSubAppId"] !== null) {
            $this->VodeoSubAppId = $param["VodeoSubAppId"];
        }

        if (array_key_exists("VodeoDistributionRange",$param) and $param["VodeoDistributionRange"] !== null) {
            $this->VodeoDistributionRange = $param["VodeoDistributionRange"];
        }

        if (array_key_exists("VodeoBucketId",$param) and $param["VodeoBucketId"] !== null) {
            $this->VodeoBucketId = $param["VodeoBucketId"];
        }

        if (array_key_exists("VodOriginScope",$param) and $param["VodOriginScope"] !== null) {
            $this->VodOriginScope = $param["VodOriginScope"];
        }

        if (array_key_exists("VodBucketId",$param) and $param["VodBucketId"] !== null) {
            $this->VodBucketId = $param["VodBucketId"];
        }
    }
}
