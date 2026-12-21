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
namespace TencentCloud\Ags\V20250920\Models;
use TencentCloud\Common\AbstractModel;

/**
 * CreatePreCacheImageTask返回参数结构体
 *
 * @method string getImage() 获取<p>镜像地址</p>
 * @method void setImage(string $Image) 设置<p>镜像地址</p>
 * @method string getImageDigest() 获取<p>镜像 Digest</p>
 * @method void setImageDigest(string $ImageDigest) 设置<p>镜像 Digest</p>
 * @method string getImageRegistryType() 获取<p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
 * @method void setImageRegistryType(string $ImageRegistryType) 设置<p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
 * @method string getPreCacheImageId() 获取<p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>使用此 ID 调用 DescribePreCacheImageTask 查询进度。查询镜像卷时，同时指定 PreCacheType 为 image_volume。</p>
 * @method void setPreCacheImageId(string $PreCacheImageId) 设置<p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>使用此 ID 调用 DescribePreCacheImageTask 查询进度。查询镜像卷时，同时指定 PreCacheType 为 image_volume。</p>
 * @method string getRequestId() 获取唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 * @method void setRequestId(string $RequestId) 设置唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
 */
class CreatePreCacheImageTaskResponse extends AbstractModel
{
    /**
     * @var string <p>镜像地址</p>
     */
    public $Image;

    /**
     * @var string <p>镜像 Digest</p>
     */
    public $ImageDigest;

    /**
     * @var string <p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
     */
    public $ImageRegistryType;

    /**
     * @var string <p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>使用此 ID 调用 DescribePreCacheImageTask 查询进度。查询镜像卷时，同时指定 PreCacheType 为 image_volume。</p>
     */
    public $PreCacheImageId;

    /**
     * @var string 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
     */
    public $RequestId;

    /**
     * @param string $Image <p>镜像地址</p>
     * @param string $ImageDigest <p>镜像 Digest</p>
     * @param string $ImageRegistryType <p>镜像仓库类型：<code>enterprise</code>、<code>personal</code>。</p>
     * @param string $PreCacheImageId <p>预热资源 ID。普通镜像以 pcimg- 开头，镜像卷以 pcvol- 开头。</p><p>使用此 ID 调用 DescribePreCacheImageTask 查询进度。查询镜像卷时，同时指定 PreCacheType 为 image_volume。</p>
     * @param string $RequestId 唯一请求 ID，由服务端生成，每次请求都会返回（若请求因其他原因未能抵达服务端，则该次请求不会获得 RequestId）。定位问题时需要提供该次请求的 RequestId。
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
        if (array_key_exists("Image",$param) and $param["Image"] !== null) {
            $this->Image = $param["Image"];
        }

        if (array_key_exists("ImageDigest",$param) and $param["ImageDigest"] !== null) {
            $this->ImageDigest = $param["ImageDigest"];
        }

        if (array_key_exists("ImageRegistryType",$param) and $param["ImageRegistryType"] !== null) {
            $this->ImageRegistryType = $param["ImageRegistryType"];
        }

        if (array_key_exists("PreCacheImageId",$param) and $param["PreCacheImageId"] !== null) {
            $this->PreCacheImageId = $param["PreCacheImageId"];
        }

        if (array_key_exists("RequestId",$param) and $param["RequestId"] !== null) {
            $this->RequestId = $param["RequestId"];
        }
    }
}
